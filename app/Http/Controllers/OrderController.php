<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\Shipment;
use App\Models\Notification;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class OrderController extends Controller
{
    public function checkout(Request $request): View|RedirectResponse
    {
        $account = $request->user();

        // Merge guest cart into DB cart if user just logged in
        $guestCart = session()->pull('guest_cart', []);
        $cart = Cart::firstOrCreate(['account_id' => $account->account_id]);

        if (! empty($guestCart)) {
            foreach ($guestCart as $entry) {
                $variant = ProductVariant::find($entry['variant_id']);
                if ($variant && $variant->stock_quantity > 0) {
                    $existing = $cart->items()->where('variant_id', $variant->variant_id)->first();
                    if ($existing) {
                        $existing->update([
                            'quantity' => min($existing->quantity + $entry['quantity'], $variant->stock_quantity),
                        ]);
                    } else {
                        $cart->items()->create([
                            'variant_id' => $variant->variant_id,
                            'quantity' => min($entry['quantity'], $variant->stock_quantity),
                        ]);
                    }
                }
            }
        }

        $cart->load('items.variant.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('shop')->with('open_cart', true);
        }

        $addresses = Address::where('account_id', $account->account_id)
            ->orderByDesc('is_default')
            ->get();

        $defaultAddress = $addresses->first();

        $subtotal = $cart->items->sum(fn ($item) => (float) $item->variant->price * $item->quantity);
        $totalQty = $cart->items->sum('quantity');

        return view('storefront.checkout', [
            'cart' => $cart,
            'addresses' => $addresses,
            'defaultAddress' => $defaultAddress,
            'subtotal' => $subtotal,
            'totalQty' => $totalQty,
            'shippingWindow' => now()->addDays(2)->format('d') . '-' . now()->addDays(4)->format('d M'),
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $account = $request->user();

        $validated = $request->validate([
            'address_id' => ['nullable', 'integer', 'exists:address,address_id'],
            'recipient_name' => ['required_without:address_id', 'nullable', 'string', 'max:150'],
            'phone_number' => ['required_without:address_id', 'nullable', 'string', 'max:30'],
            'street' => ['required_without:address_id', 'nullable', 'string', 'max:255'],
            'city' => ['required_without:address_id', 'nullable', 'string', 'max:100'],
            'region' => ['required_without:address_id', 'nullable', 'string', 'max:100'],
            'barangay' => ['required_without:address_id', 'nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', 'in:COD,GCASH'],
            'gcash_receipt' => ['exclude_unless:payment_method,GCASH', 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $cart = Cart::with('items.variant.product')
            ->where('account_id', $account->account_id)
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()->route('shop');
        }

        $receiptPath = null;
        $receiptDisk = config('filesystems.private_uploads');
        if ($validated['payment_method'] === 'GCASH') {
            $receiptPath = $request->file('gcash_receipt')->store('payments/gcash', $receiptDisk);
            if ($receiptPath === false) {
                throw new RuntimeException('Unable to store the GCash payment receipt.');
            }
        }

        try {
            $order = DB::transaction(function () use ($validated, $account, $cart, $receiptPath) {
                // 1. Resolve or create delivery address
                if (! empty($validated['address_id'])) {
                    $address = Address::where('account_id', $account->account_id)
                        ->where('address_id', $validated['address_id'])
                        ->firstOrFail();
                } else {
                    Address::where('account_id', $account->account_id)->update(['is_default' => false]);
                    $address = Address::create([
                        'account_id' => $account->account_id,
                        'recipient_name' => $validated['recipient_name'],
                        'phone_number' => $validated['phone_number'],
                        'street' => $validated['street'],
                        'city' => $validated['city'],
                        'region' => $validated['region'],
                        'barangay' => $validated['barangay'],
                        'province' => $validated['region'],
                        'postal_code' => $validated['postal_code'] ?? '0000',
                        'is_default' => true,
                    ]);
                }

                // 2. Lock & verify stock, calculate total
                $totalAmount = 0;
                foreach ($cart->items as $item) {
                    $variant = ProductVariant::where('variant_id', $item->variant_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($variant->stock_quantity < $item->quantity) {
                        abort(422, "Insufficient stock for {$item->variant->product->product_name} ({$variant->size}).");
                    }

                    $totalAmount += (float) $variant->price * $item->quantity;
                }

                // 3. Create Order
                $order = Order::create([
                    'customer_id' => $account->account_id,
                    'address_id' => $address->address_id,
                    'total_amount' => $totalAmount,
                    'order_status' => 'PENDING',
                ]);

                // 4. Create Order Items & Decrement Stock
                foreach ($cart->items as $item) {
                    $variant = ProductVariant::findOrFail($item->variant_id);

                    OrderItem::create([
                        'order_id' => $order->order_id,
                        'variant_id' => $variant->variant_id,
                        'quantity' => $item->quantity,
                        'price' => $variant->price,
                        'subtotal' => (float) $variant->price * $item->quantity,
                    ]);

                    $variant->decrement('stock_quantity', $item->quantity);
                }

                // 5. Create Payment Record
                Payment::create([
                    'order_id' => $order->order_id,
                    'payment_method' => $validated['payment_method'],
                    'amount' => $totalAmount,
                    'payment_status' => 'PENDING',
                    'proof_image' => $receiptPath,
                ]);

                // 6. Create Shipment Record
                Shipment::create([
                    'order_id' => $order->order_id,
                    'shipping_address' => implode(', ', array_filter([
                        $address->recipient_name,
                        $address->street,
                        $address->barangay,
                        $address->city,
                        $address->region ?: $address->province,
                        $address->postal_code,
                        $address->phone_number,
                    ])),
                    'shipment_status' => 'PREPARING',
                ]);

                $itemCount = (int) $cart->items->sum('quantity');

                // 7. Empty Cart
                $cart->items()->delete();

                $notificationMessage = $account->name.' placed an order for '.$itemCount.' item(s) - '.number_format($totalAmount, 2).' PHP';
                $notificationMessage .= $validated['payment_method'] === 'GCASH'
                    ? ' - GCash payment proof awaiting verification'
                    : ' - ready to fulfill';

                foreach (Account::where('role', 'ADMIN')->get() as $admin) {
                    Notification::create([
                        'sender_account_id' => $account->account_id,
                        'receiver_account_id' => $admin->account_id,
                        'message' => $notificationMessage,
                        'notification_type' => 'Order',
                        'status' => 'UNREAD',
                    ]);
                }

                return $order;
            });
        } catch (Throwable $exception) {
            $this->deleteReceipt($receiptDisk, $receiptPath);
            throw $exception;
        }

        return redirect()->route('orders.confirmation', $order->order_id);
    }

    private function deleteReceipt(string $disk, ?string $path): void
    {
        if ($path !== null) {
            Storage::disk($disk)->delete($path);
        }
    }

    // Function to show the order confirmation page
    public function index(Request $request): View
    {
        $orders = Order::with(['items', 'shipment', 'payment'])
            ->where('customer_id', $request->user()->account_id)
            ->latest('order_date')
            ->get();

        return view('user.orders', ['orders' => $orders]);
    }

    public function confirmation(Request $request, Order $order): View
    {
        abort_unless($order->customer_id === $request->user()->account_id || $request->user()->isAdmin(), 403);

        $order->load(['items.variant.product', 'address', 'payment', 'shipment']);

        return view('storefront.order-confirmation', ['order' => $order]);
    }
}