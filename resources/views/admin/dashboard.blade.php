@extends('layouts.admin')
@section('title','Dashboard')
@section('heading','School Testing Overview')
@section('header-actions')
<a href="{{ route('admin.orders.index') }}" class="border border-black px-4 py-2 font-mono text-[10px] hover:bg-black hover:text-white">ALL ORDERS</a>
<a href="{{ route('admin.inventory') }}" class="border border-black px-4 py-2 font-mono text-[10px] hover:bg-black hover:text-white">INVENTORY</a>
@endsection
@section('content')
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @php $kpis=[['Total Order Value','₱'.number_format($totalRevenue,2).' PHP'],['Total Orders',$totalOrders],['Registered Testers',$totalCustomers],['Active Orders',$pendingDelivery]]; @endphp
    @foreach($kpis as [$label,$value])
    <div class="rounded-2xl bg-[#EBEBEB] p-5">
        <p class="font-mono text-[11px] uppercase text-black/55">{{ $label }}</p>
        <p class="mt-3 text-2xl font-bold">{{ $value }}</p>
    </div>
    @endforeach
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-2">
    <section class="rounded-2xl bg-[#EBEBEB] p-6">
        <div class="flex items-center justify-between">
            <p class="font-mono text-xs font-bold">ORDER WORKFLOW</p>
            <a href="{{ route('admin.orders.index') }}" class="font-mono text-[10px] underline">VIEW ALL</a>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
            @forelse($orderStatuses as $status)
                <a href="{{ route('admin.orders.index', ['status' => $status->order_status]) }}" class="rounded-lg bg-white p-3 hover:bg-[#F5F5F5]">
                    <span class="block font-mono text-[10px] text-black/55">{{ $status->order_status }}</span>
                    <span class="mt-1 block text-xl font-bold">{{ $status->total }}</span>
                </a>
            @empty
                <p class="col-span-full rounded-lg bg-white p-4 text-xs text-black/50">No orders have been placed.</p>
            @endforelse
        </div>
    </section>

    <section class="rounded-2xl bg-[#EBEBEB] p-6">
        <div class="flex items-center justify-between">
            <p class="font-mono text-xs font-bold">PAYMENT REVIEW</p>
            <span class="rounded-full bg-white px-2 py-1 font-mono text-[10px]">{{ $pendingPaymentsCount }} pending</span>
        </div>
        <p class="mt-4 text-sm text-black/70">{{ $pendingGcashCount }} GCash receipt(s) awaiting review.</p>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
            @forelse($paymentStatuses as $status)
                <div class="rounded-lg bg-white p-3">
                    <span class="block font-mono text-[10px] text-black/55">{{ $status->payment_status }}</span>
                    <span class="mt-1 block text-xl font-bold">{{ $status->total }}</span>
                </div>
            @empty
                <p class="col-span-full rounded-lg bg-white p-4 text-xs text-black/50">No payment records yet.</p>
            @endforelse
        </div>
    </section>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-[1.4fr_1fr]">
    <section class="rounded-2xl bg-[#EBEBEB] p-6">
        <div class="flex items-center justify-between">
            <p class="font-mono text-xs font-bold">LATEST ORDERS</p>
            <a href="{{ route('admin.orders.index') }}" class="font-mono text-[10px] underline">ALL ORDERS</a>
        </div>
        <div class="mt-4 divide-y divide-black/10">
            @forelse($recentOrders as $order)
                <a href="{{ route('admin.orders.index', ['order' => $order->order_id]) }}" class="flex items-center justify-between gap-3 py-3 hover:bg-white/50">
                    <span class="min-w-0">
                        <span class="block truncate font-mono text-xs">#{{ $order->order_id }} · {{ $order->customer?->name ?? 'Unknown tester' }}</span>
                        <span class="mt-1 block text-[10px] text-black/55">{{ $order->order_status }} · {{ $order->payment?->payment_status ?? 'NO PAYMENT' }} · {{ optional($order->order_date)->format('M j, Y g:i A') }}</span>
                    </span>
                    <span class="shrink-0 font-mono text-xs">₱{{ number_format((float) $order->total_amount, 2) }}</span>
                </a>
            @empty
                <p class="py-8 text-center text-xs text-black/50">No order activity yet.</p>
            @endforelse
        </div>
    </section>

    <section class="rounded-2xl bg-[#EBEBEB] p-6">
        <div class="flex items-center justify-between">
            <p class="font-mono text-xs font-bold">RECENT REGISTRATIONS</p>
            <span class="rounded-full bg-white px-2 py-1 font-mono text-[10px]">{{ $totalCustomers }} total</span>
        </div>
        <div class="mt-4 divide-y divide-black/10">
            @forelse($recentCustomers as $customer)
                <div class="flex items-center justify-between gap-3 py-3">
                    <span class="min-w-0">
                        <span class="block truncate text-xs font-bold">{{ $customer->name }}</span>
                        <span class="mt-1 block truncate text-[10px] text-black/55">{{ $customer->email }}</span>
                    </span>
                    <span class="shrink-0 font-mono text-[10px] text-black/55">{{ optional($customer->created_at)->format('M j, Y') }}</span>
                </div>
            @empty
                <p class="py-8 text-center text-xs text-black/50">No student accounts yet.</p>
            @endforelse
        </div>
    </section>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-2">
    <section class="rounded-2xl bg-[#EBEBEB] p-6">
        <div class="flex items-center justify-between">
            <p class="font-mono text-xs font-bold">NEEDS ATTENTION · LOW STOCK</p>
            <span class="rounded-full bg-white px-2 py-1 font-mono text-[10px]">{{ $lowStockVariantsCount }}</span>
        </div>
        <div class="mt-4 space-y-2">
            @forelse($lowStockVariants as $variant)
                <div class="flex items-center justify-between gap-3 rounded-lg bg-white p-3">
                    <span class="min-w-0">
                        <span class="block truncate text-xs font-bold">{{ $variant->product?->product_name ?? 'Product unavailable' }}</span>
                        <span class="mt-1 block truncate font-mono text-[10px] text-black/50">{{ $variant->size }} · {{ $variant->sku }}</span>
                    </span>
                    <span class="shrink-0 font-mono text-xs {{ $variant->stock_quantity === 0 ? 'text-red-600' : 'text-black/70' }}">{{ $variant->stock_quantity }} left</span>
                </div>
            @empty
                <p class="rounded-lg bg-white p-4 text-xs text-black/50">No low-stock variants.</p>
            @endforelse
        </div>
        <a href="{{ route('admin.inventory', ['sort' => 'stock']) }}" class="mt-3 inline-block font-mono text-[10px] underline">MANAGE INVENTORY</a>
    </section>

    <section class="rounded-2xl bg-[#EBEBEB] p-6">
        <p class="font-mono text-xs font-bold">TOP SELLING PRODUCTS</p>
        <div class="mt-4 space-y-3">
            @forelse($topSelling as $item)
                <div class="flex items-center gap-3 rounded-xl bg-white p-3">
                    @if($item->image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($item->image) }}" alt="" class="h-14 w-14 object-cover">
                    @else
                        <div class="h-14 w-14 bg-black/10"></div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold">{{ $item->product_name }}</p>
                        <p class="font-mono text-xs text-black/50">{{ $item->units }} pcs</p>
                    </div>
                </div>
            @empty
                <p class="py-12 text-center text-xs text-black/50">No sales yet.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
