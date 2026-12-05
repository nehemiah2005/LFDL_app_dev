@extends('layouts.admin')
@section('title','Dashboard')
@section('heading','Overview')
@section('header-actions')
<a href="{{ route('admin.orders.index') }}" class="border border-black px-4 py-2 font-mono text-[10px] hover:bg-black hover:text-white">ORDERS</a>
<a href="{{ route('admin.inventory') }}" class="border border-black px-4 py-2 font-mono text-[10px] hover:bg-black hover:text-white">INVENTORY</a>
@endsection
@section('content')
<div class="grid grid-cols-4 gap-4">
    @php $kpis=[['Total Revenue','₱'.number_format($totalRevenue,2).' PHP','#22C55E','↗'],['Total Order',$totalOrders,'#A78BFA','↗'],['Total Customer',$totalCustomers,'#F4A261','↗'],['Pending Delivery',$pendingDelivery,'#F87171','!']]; @endphp
    @foreach($kpis as [$label,$value,$color,$icon])
    <div class="rounded-2xl bg-[#EBEBEB] p-5">
        <div class="mb-8 flex items-center justify-between"><span class="grid h-11 w-11 place-items-center rounded-full" style="background:{{ $color }}">{{ $icon }}</span><span class="rounded-full bg-white px-2 py-1 text-[10px] text-green-600">+12.5%</span></div>
        <p class="font-mono text-[11px] uppercase text-black/55">{{ $label }}</p><p class="mt-2 text-2xl font-bold">{{ $value }}</p>
    </div>@endforeach
</div>
<div class="mt-5 grid grid-cols-[1.6fr_1fr] gap-5">
    <section class="rounded-2xl bg-[#EBEBEB] p-6">
        <div class="flex items-center justify-between">
            <p class="font-mono text-xs font-bold">NEEDS ATTENTION</p>
            <a href="{{ route('admin.orders.index', ['status' => 'PENDING']) }}" class="font-mono text-[10px] underline">VIEW ORDERS</a>
        </div>
        <div class="mt-5 grid gap-6 sm:grid-cols-2">
            <div>
                <div class="flex items-center justify-between">
                    <p class="font-mono text-[10px] font-bold">PENDING ORDERS</p>
                    <span class="rounded-full bg-white px-2 py-1 font-mono text-[10px]">{{ $pendingOrdersCount }}</span>
                </div>
                <div class="mt-3 space-y-2">
                    @forelse($pendingOrders as $order)
                        <a href="{{ route('admin.orders.index', ['status' => 'PENDING', 'order' => $order->order_id]) }}" class="flex items-center justify-between gap-3 rounded-lg bg-white p-3 hover:bg-[#F5F5F5]">
                            <span class="min-w-0">
                                <span class="block font-mono text-xs">#{{ $order->order_id }} · {{ $order->customer?->name ?? 'Guest' }}</span>
                                <span class="mt-1 block text-[10px] text-black/50">{{ optional($order->order_date)->format('M j, Y') }}</span>
                            </span>
                            <span class="shrink-0 font-mono text-xs">₱{{ number_format((float) $order->total_amount, 2) }}</span>
                        </a>
                    @empty
                        <p class="rounded-lg bg-white p-4 text-xs text-black/50">No pending orders.</p>
                    @endforelse
                </div>
            </div>
            <div>
                <div class="flex items-center justify-between">
                    <p class="font-mono text-[10px] font-bold">LOW STOCK · 10 OR FEWER</p>
                    <span class="rounded-full bg-white px-2 py-1 font-mono text-[10px]">{{ $lowStockVariantsCount }}</span>
                </div>
                <div class="mt-3 space-y-2">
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
            </div>
        </div>
    </section>
    <section class="rounded-2xl bg-[#EBEBEB] p-6"><p class="font-mono text-xs font-bold">TOP SELLING PRODUCTS</p><div class="mt-5 space-y-3">
        @forelse($topSelling as $item)<div class="flex items-center gap-3 rounded-xl bg-white p-3">@if($item->image)<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($item->image) }}" alt="" class="h-14 w-14 object-cover">@else<div class="h-14 w-14 bg-black/10"></div>@endif<div class="min-w-0 flex-1"><p class="truncate text-sm font-bold">{{ $item->product_name }}</p><p class="font-mono text-xs text-black/50">{{ $item->units }} pcs</p></div></div>@empty<p class="py-12 text-center text-xs text-black/50">No sales yet.</p>@endforelse
    </div></section>
</div>
@endsection
