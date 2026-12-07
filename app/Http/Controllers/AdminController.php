<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Lookbook;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use Carbon\CarbonImmutable;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    private function salesData(Request $request): array
    {
        $period = (string) $request->query('period', 'monthly');
        if (! in_array($period, ['yearly', 'quarterly', 'monthly', 'weekly', 'custom'], true)) {
            $period = 'monthly';
        }

        $year = (int) $request->query('year', $period === 'weekly' ? now()->isoWeekYear : now()->year);
        $month = (int) $request->query('month', now()->month);
        $quarter = (int) $request->query('quarter', (int) ceil(now()->month / 3));
        $week = (int) $request->query('week', now()->isoWeek);
        $month = max(1, min(12, $month));
        $quarter = max(1, min(4, $quarter));

        $labels = [];
        $bucketMode = 'day';
        $weeksInYear = null;

        if ($period === 'weekly') {
            $weeksInYear = (int) CarbonImmutable::create($year, 12, 28)->isoWeek();
            $week = max(1, min($weeksInYear, $week));
            $start = CarbonImmutable::create($year, 1, 4)->setISODate($year, $week)->startOfWeek();
            $end = $start->endOfWeek();
            $income = array_fill(1, 7, 0.0);
            for ($day = 1; $day <= 7; $day++) {
                $labels[$day] = $start->addDays($day - 1)->format('D');
            }
            $rangeLabel = $start->format('M d, Y').' - '.$end->format('M d, Y');
        } elseif ($period === 'yearly') {
            $start = CarbonImmutable::create($year, 1, 1)->startOfDay();
            $end = $start->endOfYear();
            $bucketMode = 'month';
            $income = array_fill(1, 12, 0.0);
            $labels = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'];
            $rangeLabel = "January - December {$year}";
        } elseif ($period === 'quarterly') {
            $firstMonth = (($quarter - 1) * 3) + 1;
            $start = CarbonImmutable::create($year, $firstMonth, 1)->startOfDay();
            $end = $start->addMonths(3)->subDay()->endOfDay();
            $bucketMode = 'month';
            $income = array_fill(1, 3, 0.0);
            $labels = [];
            for ($index = 0; $index < 3; $index++) {
                $labels[$index + 1] = $start->addMonths($index)->format('M');
            }
            $rangeLabel = "Q{$quarter} {$year}";
        } elseif ($period === 'custom') {
            try {
                $start = $request->query('start_date')
                    ? CarbonImmutable::createFromFormat('Y-m-d', (string) $request->query('start_date'))->startOfDay()
                    : now()->startOfMonth();
                $end = $request->query('end_date')
                    ? CarbonImmutable::createFromFormat('Y-m-d', (string) $request->query('end_date'))->endOfDay()
                    : now()->endOfMonth();
            } catch (\Throwable) {
                $start = now()->startOfMonth();
                $end = now()->endOfMonth();
            }

            if ($end->lt($start)) {
                [$start, $end] = [$end->startOfDay(), $start->endOfDay()];
            }

            $spanDays = $start->diffInDays($end) + 1;
            if ($spanDays <= 31) {
                $bucketMode = 'day';
                $bucketCount = (int) $spanDays;
                $income = array_fill(1, $bucketCount, 0.0);
                for ($index = 0; $index < $bucketCount; $index++) {
                    $labels[$index + 1] = $start->addDays($index)->format('M d');
                }
            } elseif ($spanDays <= 92) {
                $bucketMode = 'week';
                $bucketCount = (int) ceil($spanDays / 7);
                $income = array_fill(1, $bucketCount, 0.0);
                for ($index = 0; $index < $bucketCount; $index++) {
                    $labels[$index + 1] = $start->addDays($index * 7)->format('M d');
                }
            } else {
                $bucketMode = 'month';
                $cursor = $start->startOfMonth();
                $bucketCount = 0;
                $income = [];
                do {
                    $bucketCount++;
                    $labels[$bucketCount] = $cursor->format('M Y');
                    $income[$bucketCount] = 0.0;
                    $cursor = $cursor->addMonth();
                } while ($cursor->startOfMonth()->lte($end->startOfMonth()));
            }
            $rangeLabel = $start->format('M d, Y').' - '.$end->format('M d, Y');
        } else {
            $start = CarbonImmutable::create($year, $month, 1)->startOfDay();
            $end = $start->endOfMonth();
            $bucketMode = 'day';
            $income = array_fill(1, (int) $start->daysInMonth, 0.0);
            for ($day = 1; $day <= $start->daysInMonth; $day++) {
                $labels[$day] = (string) $day;
            }
            $rangeLabel = $start->format('F Y');
        }

        foreach (Order::whereBetween('order_date', [$start, $end])->get(['total_amount', 'order_date']) as $order) {
            $orderDate = CarbonImmutable::instance($order->order_date);

            if ($bucketMode === 'month') {
                if ($period === 'yearly') {
                    $bucket = (int) $orderDate->month;
                } elseif ($period === 'quarterly') {
                    $bucket = (int) $orderDate->month - $start->month + 1;
                } else {
                    $bucket = ((int) $orderDate->year - $start->year) * 12
                        + (int) $orderDate->month - (int) $start->month + 1;
                }
            } elseif ($bucketMode === 'week') {
                $bucket = (int) floor($start->diffInDays($orderDate) / 7) + 1;
            } else {
                $bucket = $period === 'monthly'
                    ? (int) $orderDate->day
                    : (int) $start->diffInDays($orderDate) + 1;
            }

            if (isset($income[$bucket])) {
                $income[$bucket] += (float) $order->total_amount;
            }
        }

        $incomeTotal = array_sum($income);
        $expenseTotal = max(0, $incomeTotal * 0.42);
        $bucketCount = count($income);
        $expenses = array_fill(1, $bucketCount, $bucketCount > 0 ? round($expenseTotal / $bucketCount, 2) : 0.0);

        return [
            'period' => $period,
            'month' => $month,
            'quarter' => $quarter,
            'week' => $week,
            'weeksInYear' => $period === 'weekly' ? $weeksInYear : null,
            'year' => $year,
            'startDate' => $start->format('Y-m-d'),
            'endDate' => $end->format('Y-m-d'),
            'rangeLabel' => $rangeLabel,
            'monthLabel' => $rangeLabel,
            'labels' => $labels,
            'income' => $income,
            'expenses' => $expenses,
            'incomeTotal' => $incomeTotal,
            'revenue' => $income,
            'revenueTotal' => $incomeTotal,
            'expenseTotal' => $expenseTotal,
            'balance' => $incomeTotal - $expenseTotal,
            'netIncomeTotal' => $incomeTotal - $expenseTotal,
        ];
    }

    public function dashboard(): View
    {
        $totalRevenue = (float) Order::sum('total_amount');
        $totalOrders = Order::count();
        $totalCustomers = Account::where('role', 'USER')->count();
        $pendingDelivery = Order::whereIn('order_status', ['PENDING', 'PROCESSING', 'SHIPPED', 'PREPARING'])->count();
        $orderStatuses = Order::query()
            ->select('order_status', DB::raw('COUNT(*) as total'))
            ->groupBy('order_status')
            ->orderBy('order_status')
            ->get();
        $paymentStatuses = Payment::query()
            ->select('payment_status', DB::raw('COUNT(*) as total'))
            ->groupBy('payment_status')
            ->orderBy('payment_status')
            ->get();
        $pendingPaymentsCount = Payment::where('payment_status', 'PENDING')->count();
        $pendingGcashCount = Payment::where('payment_method', 'GCASH')
            ->where('payment_status', 'PENDING')
            ->count();
        $recentOrders = Order::with(['customer', 'payment'])
            ->latest('order_date')
            ->limit(8)
            ->get();
        $recentCustomers = Account::where('role', 'USER')
            ->latest('created_at')
            ->limit(5)
            ->get();
        $lowStockVariantsCount = ProductVariant::where('stock_quantity', '<=', 10)->count();
        $lowStockVariants = ProductVariant::with('product')
            ->where('stock_quantity', '<=', 10)
            ->orderBy('stock_quantity')
            ->limit(5)
            ->get();
        $topSelling = DB::table('order_item')
            ->join('product_variant', 'order_item.variant_id', '=', 'product_variant.variant_id')
            ->join('product', 'product_variant.product_id', '=', 'product.product_id')
            ->select('product.product_id', 'product.product_name', 'product.image', DB::raw('SUM(order_item.quantity) as units'))
            ->groupBy('product.product_id', 'product.product_name', 'product.image')
            ->orderByDesc('units')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalCustomers',
            'pendingDelivery',
            'orderStatuses',
            'paymentStatuses',
            'pendingPaymentsCount',
            'pendingGcashCount',
            'recentOrders',
            'recentCustomers',
            'lowStockVariantsCount',
            'lowStockVariants',
            'topSelling',
        ));
    }

    public function analytics(Request $request): View
    {
        return view('admin.analytics', ['sales' => $this->salesData($request)]);
    }

    public function products(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $products = Product::with(['category', 'variants'])
            ->when($search !== '', fn ($q) => $q->where('product_name', 'like', "%{$search}%"))
            ->latest('created_at')->get();
        $categories = Category::orderBy('category_name')->get();
        return view('admin.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'integer', 'exists:category,category_id'],
            'status' => ['required', 'in:AVAILABLE,UNAVAILABLE'],
            'image' => ['nullable', 'image', 'max:5120'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.size' => ['required', 'string', 'max:50'],
            'variants.*.sku' => ['required', 'string', 'max:100', 'distinct', 'unique:product_variant,sku'],
            'variants.*.price' => ['required', 'numeric', 'min:0'],
            'variants.*.stock_quantity' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $image = $request->hasFile('image')
                ? $request->file('image')->store('products', config('filesystems.uploads'))
                : null;
            $product = Product::create([
                'category_id' => $validated['category_id'],
                'created_by' => $request->user()->account_id,
                'product_name' => $validated['product_name'],
                'description' => $validated['description'] ?? null,
                'image' => $image,
                'status' => $validated['status'],
            ]);
            foreach ($validated['variants'] as $variant) {
                $product->variants()->create($variant);
            }
        });
        return back()->with('status', 'Product added.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'integer', 'exists:category,category_id'],
            'status' => ['required', 'in:AVAILABLE,UNAVAILABLE'],
            'image' => ['nullable', 'image', 'max:5120'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.variant_id' => ['nullable', 'integer'],
            'variants.*.size' => ['required', 'string', 'max:50'],
            'variants.*.sku' => ['required', 'string', 'max:100', 'distinct'],
            'variants.*.price' => ['required', 'numeric', 'min:0'],
            'variants.*.stock_quantity' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $validated, $product) {
            $data = [
                'category_id' => $validated['category_id'],
                'updated_by' => $request->user()->account_id,
                'product_name' => $validated['product_name'],
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
            ];
            if ($request->hasFile('image')) {
                if ($product->image) Storage::disk(config('filesystems.uploads'))->delete($product->image);
                $data['image'] = $request->file('image')->store('products', config('filesystems.uploads'));
            }
            $product->update($data);
            $variantIds = [];
            foreach ($validated['variants'] as $variant) {
                $existing = ! empty($variant['variant_id'])
                    ? $product->variants()->where('variant_id', $variant['variant_id'])->first()
                    : null;

                // The submitted edit form may omit variant_id when Alpine.js
                // restores an older seed or browser state. Match its SKU in that
                // case so existing variants are updated rather than inserted.
                if (! $existing && ! empty($variant['sku'])) {
                    $existing = $product->variants()->where('sku', $variant['sku'])->first();
                }

                if ($existing) {
                    $existing->update([
                        'size' => $variant['size'],
                        'sku' => $variant['sku'],
                        'price' => $variant['price'],
                        'stock_quantity' => $variant['stock_quantity'],
                    ]);
                    $variantIds[] = $existing->variant_id;
                } else {
                    $new = $product->variants()->create($variant);
                    $variantIds[] = $new->variant_id;
                }
            }
            $product->variants()->whereNotIn('variant_id', $variantIds)->delete();
        });
        return back()->with('status', 'Product updated.');
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        if ($product->variants()->whereHas('orderItems')->exists()) {
            return back()->with('status', 'This product has order history and cannot be deleted. Set its status to UNAVAILABLE instead.');
        }

        $image = $product->image;
        $product->delete();

        if ($image) {
            Storage::disk(config('filesystems.uploads'))->delete($image);
        }

        return back()->with('status', 'Product removed.');
    }

    public function inventory(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $sort = $request->query('sort', 'name');
        $variants = ProductVariant::with('product.category')
            ->whereHas('product', fn ($q) => $q->when($search !== '', fn ($p) => $p->where('product_name', 'like', "%{$search}%")))
            ->get()
            ->sortBy(fn ($v) => $sort === 'stock' ? $v->stock_quantity : $v->product->product_name)
            ->values();
        $activeProduct = Product::where('status', 'AVAILABLE')->count();
        $popularProduct = DB::table('order_item')->join('product_variant', 'order_item.variant_id', '=', 'product_variant.variant_id')->join('product', 'product_variant.product_id', '=', 'product.product_id')->select('product.product_name', DB::raw('SUM(order_item.quantity) as units'))->groupBy('product.product_name')->orderByDesc('units')->first();
        $productSold = (int) DB::table('order_item')->sum('quantity');
        return view('admin.inventory', compact('variants', 'activeProduct', 'popularProduct', 'productSold'));
    }

    public function updateInventory(Request $request, ProductVariant $variant): RedirectResponse
    {
        $validated = $request->validate(['stock_quantity' => ['required', 'integer', 'min:0']]);
        $variant->update($validated);
        return back()->with('status', 'Stock updated.');
    }

    public function orders(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $status = $request->query('status');
        $orders = Order::with(['customer', 'items.variant.product', 'payment', 'shipment'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            })
            ->when($status && $status !== 'ANY', fn ($q) => $q->where('order_status', $status))
            ->latest('order_date')->paginate(20)->withQueryString();
        $selected = $orders->getCollection()->first();
        if ($request->query('order')) {
            $selected = $orders->getCollection()->firstWhere('order_id', (int) $request->query('order')) ?? $selected;
        }
        return view('admin.orders', compact('orders', 'selected'));
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'order_status' => ['required', 'string', 'max:50'],
            'payment_status' => ['required', 'string', 'max:50'],
            'shipment_status' => ['required', 'string', 'max:50'],
            'courier' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);
        DB::transaction(function () use ($request, $order, $validated) {
            $order->update(['order_status' => $validated['order_status'], 'processed_by' => $request->user()->account_id]);
            $paymentUpdates = ['payment_status' => $validated['payment_status']];
            if ($validated['payment_status'] === 'PAID') {
                $paymentUpdates['payment_date'] = now();
            }
            $order->payment()->update($paymentUpdates);
            $order->shipment()->updateOrCreate(
                ['order_id' => $order->order_id],
                [
                    'shipment_status' => $validated['shipment_status'],
                    'courier' => $validated['courier'],
                    'tracking_number' => $validated['tracking_number'],
                    'shipping_address' => $order->address ? implode(', ', array_filter([
                        $order->address->recipient_name,
                        $order->address->street,
                        $order->address->barangay,
                        $order->address->city,
                        $order->address->region ?: $order->address->province,
                    ])) : '',
                ]
            );
        });
        return back()->with('status', 'Order #'.$order->order_id.' updated.');
    }

    public function paymentProof(Payment $payment): StreamedResponse
    {
        abort_unless($payment->payment_method === 'GCASH' && $payment->proof_image, 404);

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk(config('filesystems.private_uploads'));
        abort_unless($disk->exists($payment->proof_image), 404);

        return $disk->response($payment->proof_image, null, [
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }

    public function reports(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $days = (int) $request->query('range', 30);
        $messages = ContactMessage::when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
            ->where('created_at', '>=', now()->subDays($days))
            ->latest('created_at')->get();
        $unreadCount = ContactMessage::where('is_read', false)->count();
        return view('admin.reports', compact('messages', 'unreadCount'));
    }

    public function markMessageRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => true]);
        return back();
    }

    public function notifications(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $days = (int) $request->query('range', 30);
        $notifications = Notification::with('sender')
            ->where('receiver_account_id', $request->user()->account_id)
            ->when($search !== '', fn ($q) => $q->where('message', 'like', "%{$search}%"))
            ->where('created_at', '>=', now()->subDays($days))
            ->latest('created_at')->get();
        $unreadCount = $notifications->where('status', 'UNREAD')->count();
        return view('admin.notifications', compact('notifications', 'unreadCount'));
    }

    public function broadcastNotification(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'channels' => ['required', 'array', 'min:1'],
            'channels.*' => ['in:email,phone'],
        ]);

        $customers = Account::where('role', 'USER')
            ->where('account_status', 'ACTIVE')
            ->get(['account_id', 'email', 'phone_number']);

        DB::transaction(function () use ($customers, $validated, $request): void {
            foreach ($customers as $customer) {
                Notification::create([
                    'sender_account_id' => $request->user()->account_id,
                    'receiver_account_id' => $customer->account_id,
                    'message' => $validated['message'],
                    'notification_type' => 'Promo',
                    'status' => 'UNREAD',
                ]);
            }
        });

        $emailCount = 0;
        if (in_array('email', $validated['channels'], true)) {
            foreach ($customers as $customer) {
                Mail::raw($validated['message'], function ($mail) use ($customer): void {
                    $mail->to($customer->email)->subject('LIVE FAST, DIE LAST. notification');
                });
                $emailCount++;
            }
        }

        $phoneCount = $customers->whereNotNull('phone_number')->count();
        $phoneStatus = in_array('phone', $validated['channels'], true)
            ? " {$phoneCount} users have phone numbers, but phone delivery was not sent because no SMS provider is configured."
            : '';

        return redirect()->route('admin.notifications')->with(
            'status',
            "Notification released to {$customers->count()} active users."
            .($emailCount > 0 ? " Email sent to {$emailCount} users." : '')
            .$phoneStatus
        );
    }

    public function markNotificationRead(Request $request, Notification $notification): RedirectResponse
    {
        /** @var Account $account */
        $account = $request->user();
        abort_unless((int) $notification->receiver_account_id === (int) $account->account_id || $account->isAdmin(), 403);
        $notification->update(['status' => 'READ']);
        return back();
    }

    public function settings(): View
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $account = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:account,email,'.($account->account_id).',account_id'],
            'phone_number' => ['nullable', 'string', 'max:25'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);
        $account->name = $validated['name'];
        $account->email = $validated['email'];
        $account->phone_number = $validated['phone_number'] ?? null;
        if (! empty($validated['password'])) $account->password = Hash::make($validated['password']);
        $account->save();
        return back()->with('status', 'Settings updated.');
    }

    public function community(Request $request): View
    {
    abort_unless($request->user()?->isAdmin(), 403);

    $query = \App\Models\CommunityPost::withCount('comments')->latest('created_at');

    if ($search = $request->query('search')) {
        $query->where('caption', 'like', "%{$search}%");
    }

    if ($range = $request->query('range')) {
        $days = match ($range) {
            '7d' => 7,
            '30d' => 30,
            '90d' => 90,
            default => null,
        };
        if ($days) {
            $query->where('created_at', '>=', now()->subDays($days));
        }
    }

    return view('admin.community', [
        'posts' => $query->get(),
    ]);
    }

    public function storeCommunityPost(Request $request): RedirectResponse
    {
    abort_unless($request->user()?->isAdmin(), 403);

    $validated = $request->validate([
        'image' => ['required', 'image', 'max:5120'],
        'caption' => ['required', 'string', 'max:2000'],
    ]);

    $disk = config('filesystems.uploads');
    $diskConfig = config("filesystems.disks.{$disk}", []);

    Log::info('Community image upload storage configuration', [
        'disk' => $disk,
        'key_configured' => filled($diskConfig['key'] ?? null),
        'secret_configured' => filled($diskConfig['secret'] ?? null),
        'bucket_configured' => filled($diskConfig['bucket'] ?? null),
        'region_configured' => filled($diskConfig['region'] ?? null),
    ]);

    $path = $request->file('image')->store('community', $disk);

    \App\Models\CommunityPost::create([
        'account_id' => $request->user()->account_id,
        'image' => $path,
        'caption' => $validated['caption'],
    ]);

    return redirect()->route('admin.community');
    }

    public function lookbook(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $search = trim((string) $request->query('search'));
        $photos = Lookbook::with('uploader')
            ->when($search !== '', fn ($query) => $query->where('caption', 'like', "%{$search}%"))
            ->latest('created_at')
            ->get();

        return view('admin.lookbook', compact('photos'));
    }

    public function storeLookbook(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'image' => ['required', 'image', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('image')->store('lookbook', config('filesystems.uploads'));

        Lookbook::create([
            'account_id' => $request->user()->account_id,
            'image' => $path,
            'caption' => $validated['caption'] ?? null,
        ]);

        return redirect()->route('admin.lookbook')
            ->with('status', 'Lookbook image published.');
    }

    public function destroyLookbook(Lookbook $lookbook): RedirectResponse
    {
        abort_unless(request()->user()?->isAdmin(), 403);

        Storage::disk(config('filesystems.uploads'))->delete($lookbook->image);
        $lookbook->delete();

        return redirect()->route('admin.lookbook')
            ->with('status', 'Lookbook image removed.');
    }

}