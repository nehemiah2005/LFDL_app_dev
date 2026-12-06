@extends('layouts.admin')
@section('title','Orders') @section('heading','Orders')
@section('header-actions')
<form class="relative"><input name="search" value="{{ request('search') }}" placeholder="Search orders" class="h-11 w-64 rounded-full border border-black/40 px-5"></form>
@endsection
@section('content')
@php
$orderJson = $orders->map(fn($o)=>[
 'order_id'=>$o->order_id,'customer'=>$o->customer?->name,'status'=>$o->order_status,'total'=>(float)$o->total_amount,'date'=>optional($o->order_date)->format('M j, Y'),'payment_status'=>$o->payment?->payment_status,'payment_method'=>$o->payment?->payment_method,'gcash_receipt_url'=>$o->payment?->proof_image ? route('admin.payments.proof', $o->payment->payment_id) : null,'shipment_status'=>$o->shipment?->shipment_status,'courier'=>$o->shipment?->courier,'tracking_number'=>$o->shipment?->tracking_number,
 'items'=>$o->items->map(fn($i)=>['name'=>$i->variant?->product?->product_name,'size'=>$i->variant?->size,'quantity'=>$i->quantity,'price'=>(float)$i->price,'image'=>$i->variant?->product?->image ? \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($i->variant->product->image) : null])->values()
])->values();
@endphp
<div x-data="{orders:{{ Illuminate\Support\Js::from($orderJson) }}, selected:{{ Illuminate\Support\Js::from($selected ? $orderJson->firstWhere('order_id',$selected->order_id) : null) }}}" class="grid grid-cols-[1fr_420px] gap-5">
<div>
<div class="mb-4 flex gap-2">
<form><select name="status" onchange="this.form.submit()" class="rounded-full border border-black/40 px-4 py-2 font-mono text-xs"><option value="ANY">Any Status</option>@foreach(['PENDING','PROCESSING','SHIPPED','COMPLETED','CANCELLED'] as $status)<option value="{{ $status }}" @selected(request('status')==$status)>{{ ucfirst(strtolower($status)) }}</option>@endforeach</select></form>
<button class="rounded-full border border-black/40 px-4 py-2 font-mono text-xs">₱200 - ₱2,000</button>
<button class="rounded-full border border-black/40 px-4 py-2 font-mono text-xs">Sort by date</button>
</div>
<div class="overflow-hidden rounded-xl border border-black/10">
<div class="grid grid-cols-[1fr_1.2fr_.8fr_.8fr_.8fr] bg-[#EBEBEB] px-4 py-3 font-mono text-[10px]"><span>ORDER</span><span>CUSTOMER</span><span>STATUS</span><span>TOTAL</span><span>DATE</span></div>
@foreach($orders as $order)<button type="button" @click="selected=orders.find(o=>o.order_id==={{ $order->order_id }})" class="grid w-full grid-cols-[1fr_1.2fr_.8fr_.8fr_.8fr] items-center border-t border-black/10 px-4 py-4 text-left hover:bg-[#F5F5F5]"><span class="font-mono text-xs">#{{ $order->order_id }}</span><span class="text-xs">{{ $order->customer->name ?? '—' }}</span><span class="w-fit rounded-full bg-[#EBEBEB] px-2 py-1 font-mono text-[9px]">{{ $order->order_status }}</span><span class="font-mono text-xs">₱{{ number_format((float)$order->total_amount,2) }}</span><span class="font-mono text-[10px]">{{ optional($order->order_date)->format('M j') }}</span></button>@endforeach
</div>
@if($orders->hasPages())
    <div class="mt-4">{{ $orders->links() }}</div>
@endif
</div>
<aside x-show="selected" class="min-h-170 rounded-2xl bg-lfdl-black p-6 text-white">
<template x-if="selected">
<div>
<p class="font-mono text-xs text-white/50">ORDER</p><h2 class="mt-2 text-2xl font-bold">#<span x-text="selected.order_id"></span></h2>
<div class="mt-5 flex gap-2"><span class="rounded-full bg-white px-3 py-1 text-[10px] text-black" x-text="selected.status"></span><span class="rounded-full border border-white/30 px-3 py-1 text-[10px]" x-text="selected.payment_status"></span></div>
<a x-show="selected.gcash_receipt_url" :href="selected.gcash_receipt_url" target="_blank" rel="noopener" class="mt-4 inline-block border border-white/40 px-3 py-2 font-mono text-[10px] hover:bg-white hover:text-black">VIEW GCASH RECEIPT</a>
<div class="mt-8 border-t border-white/20 pt-5"><p class="font-mono text-[10px] text-white/50">CUSTOMER</p><p class="mt-2 text-sm" x-text="selected.customer"></p><div class="mt-4 flex gap-2"><button class="flex-1 border border-white/30 py-2 text-xs">Text</button><button class="flex-1 border border-white/30 py-2 text-xs">Message</button></div></div>
<div class="mt-6"><p class="font-mono text-[10px] text-white/50">ORDER ITEMS</p><template x-for="item in selected.items"><div class="mt-3 flex items-center gap-3 border-b border-white/10 pb-3"><img x-show="item.image" :src="item.image" class="h-12 w-12 object-cover"><div class="flex-1"><p class="text-xs" x-text="item.name"></p><p class="mt-1 text-[10px] text-white/50" x-text="'Qty '+item.quantity+' · '+item.size"></p></div><p class="font-mono text-xs" x-text="'₱'+Number(item.price).toFixed(2)"></p></div></template></div>
<form :action="'{{ url('/admin/orders') }}/'+selected.order_id" method="POST" class="mt-6 space-y-3">@csrf @method('PATCH')<div class="grid grid-cols-2 gap-2"><label class="text-[10px]">ORDER STATUS<select name="order_status" class="mt-1 w-full border border-white/30 bg-black px-2 py-2 text-xs"><option>PENDING</option><option>PROCESSING</option><option>SHIPPED</option><option>COMPLETED</option><option>CANCELLED</option></select></label><label class="text-[10px]">PAYMENT<select name="payment_status" class="mt-1 w-full border border-white/30 bg-black px-2 py-2 text-xs"><option>PENDING</option><option>PAID</option><option>FAILED</option><option>REFUNDED</option></select></label></div><label class="block text-[10px]">SHIPMENT<select name="shipment_status" class="mt-1 w-full border border-white/30 bg-black px-2 py-2 text-xs"><option>PREPARING</option><option>SHIPPED</option><option>IN_TRANSIT</option><option>DELIVERED</option></select></label><input name="courier" :value="selected.courier||''" placeholder="Courier" class="w-full border border-white/30 bg-black px-3 py-2 text-xs"><input name="tracking_number" :value="selected.tracking_number||''" placeholder="Tracking number" class="w-full border border-white/30 bg-black px-3 py-2 text-xs"><button class="w-full border border-white py-3 font-mono text-xs hover:bg-white hover:text-black">UPDATE FULFILLMENT</button></form>
</div></template>
</aside>
</div>
@endsection
