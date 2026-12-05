@extends('layouts.admin')
@section('title','Inventory') @section('heading','Product List')
@section('header-actions')
<form class="flex gap-2"><input name="search" value="{{ request('search') }}" placeholder="Search" class="h-11 w-64 rounded-full border border-black/40 px-5"><select name="sort" onchange="this.form.submit()" class="rounded-full border border-black/40 px-4 font-mono text-xs"><option value="name">Sort by name</option><option value="stock">Sort by stock</option></select></form>
@endsection
@section('content')
<div class="grid grid-cols-4 gap-4">
<div class="rounded-2xl bg-[#EBEBEB] p-5"><p class="font-mono text-[10px] text-black/50">ACTIVE PRODUCT</p><p class="mt-6 text-3xl font-bold">{{ $activeProduct }}</p></div>
<div class="rounded-2xl bg-[#EBEBEB] p-5"><p class="font-mono text-[10px] text-black/50">POPULAR PRODUCT</p><p class="mt-6 text-xl font-bold">{{ $popularProduct->product_name ?? '—' }}</p></div>
<div class="rounded-2xl bg-[#EBEBEB] p-5"><p class="font-mono text-[10px] text-black/50">PERFORMANCE</p><div class="mt-7 flex gap-2"><span class="h-2 flex-1 rounded-full bg-red-500"></span><span class="h-2 flex-1 rounded-full bg-green-500"></span></div><div class="mt-2 flex justify-between text-[10px]"><span>BAD</span><span>GOOD</span></div></div>
<div class="rounded-2xl bg-[#EBEBEB] p-5"><p class="font-mono text-[10px] text-black/50">PRODUCT SOLD</p><p class="mt-6 text-3xl font-bold">{{ $productSold }}</p></div>
</div>
<div class="mt-6 overflow-hidden rounded-xl border border-black/10">
@foreach($variants as $variant)
<div class="grid grid-cols-[56px_1.7fr_1fr_1fr_1fr] items-center gap-4 border-b border-black/10 px-4 py-3 last:border-0">
@if($variant->product->image)<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($variant->product->image) }}" class="h-14 w-14 object-cover" alt="">@else<div class="h-14 w-14 bg-[#EBEBEB]"></div>@endif
<div><p class="font-mono text-xs font-bold">{{ $variant->product->product_name }}</p><p class="mt-1 text-xs text-black/50">{{ $variant->size }} · {{ $variant->sku }}</p></div>
<div><p class="text-[10px] text-black/50">PERFORMANCE</p><div class="mt-2 h-2 w-24 rounded-full bg-red-100"><div class="h-2 rounded-full {{ $variant->stock_quantity>10?'bg-green-500':'bg-red-500' }}" style="width:{{ min(100,max(10,$variant->stock_quantity)) }}%"></div></div></div>
<form method="POST" action="{{ route('admin.inventory.update',$variant) }}" class="flex items-center gap-2">@csrf @method('PATCH')<div><p class="text-[10px] text-black/50">STOCK</p><input name="stock_quantity" type="number" min="0" value="{{ $variant->stock_quantity }}" class="mt-1 h-9 w-20 border border-black/20 px-2 font-mono text-xs"></div><button class="mt-5 border-b text-[10px]">SAVE</button></form>
<div><p class="text-[10px] text-black/50">PRODUCT PRICE</p><p class="mt-2 font-mono text-xs">₱{{ number_format((float)$variant->price,2) }} PHP</p></div>
</div>
@endforeach
</div>
@endsection
