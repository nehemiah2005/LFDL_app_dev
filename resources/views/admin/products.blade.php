@extends('layouts.admin')
@section('title','Products') @section('heading','Products')
@section('header-actions')
<form class="relative"><input name="search" value="{{ request('search') }}" placeholder="Search products" class="h-11 w-64 rounded-full border border-black/40 px-5 pr-10 text-sm"></form>
<button @click="$dispatch('open-product-modal')" class="rounded-full border border-black px-5 py-2.5 font-mono text-xs">+ ADD PRODUCT</button>
@endsection
@section('content')
@if($errors->any())
    <div class="mb-6 border border-red-600 bg-red-50 px-5 py-3 font-mono text-xs text-red-800" role="alert">
        <p class="font-bold">The product could not be saved:</p>
        <ul class="mt-2 list-inside list-disc">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div x-data="{open:{{ $errors->any() && old('_product_form') === 'create' ? 'true' : 'false' }}, editing:false, product:null, variants:{{ Illuminate\Support\Js::from(old('_product_form') === 'create' ? old('variants', [['size' => 'One Size', 'sku' => '', 'price' => '', 'stock_quantity' => 0]]) : [['size' => 'One Size', 'sku' => '', 'price' => '', 'stock_quantity' => 0]]) }}}" @open-product-modal.window="open=true; editing=false; product=null; variants=[{size:'One Size',sku:'',price:'',stock_quantity:0}]">
<div class="grid grid-cols-4 gap-5">
@foreach($products as $product)
<button type="button" class="text-left" @click="open=true; editing=true; product={{ Illuminate\Support\Js::from($product->only(['product_id','product_name','description','category_id','status','image'])) }}; variants={{ Illuminate\Support\Js::from($product->variants->map(fn($v)=>['variant_id'=>$v->variant_id,'size'=>$v->size,'sku'=>$v->sku,'price'=>(float)$v->price,'stock_quantity'=>$v->stock_quantity])->values()) }}">
    <div class="aspect-3/4 overflow-hidden bg-[#EBEBEB]">@if($product->image)<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($product->image) }}" alt="{{ $product->product_name }}" class="h-full w-full object-cover">@else<div class="grid h-full place-items-center font-mono text-xs text-black/40">NO IMAGE</div>@endif</div>
    <div class="mt-3"><p class="font-mono text-xs font-bold uppercase">{{ $product->product_name }}</p><p class="mt-1 font-mono text-xs">₱{{ number_format((float)($product->variants->min('price') ?? 0),2) }} PHP</p></div>
</button>
@endforeach
</div>
<div x-show="open" x-cloak class="fixed inset-0 z-50 flex justify-end bg-black/40" @keydown.escape.window="open=false">
<div class="h-full w-560px overflow-y-auto bg-black p-8 text-white" @click.outside="open=false">
<div class="flex justify-between"><h2 class="font-mono text-sm" x-text="editing?'EDIT PRODUCT':'ADD PRODUCT'"></h2><button @click="open=false">×</button></div>
<form :action="editing ? '{{ url('/admin/products') }}/'+product.product_id : '{{ route('admin.products.store') }}'" method="POST" enctype="multipart/form-data" class="mt-8 space-y-5">
@csrf <input type="hidden" name="_product_form" :value="editing ? 'edit' : 'create'"><template x-if="editing"><input type="hidden" name="_method" value="PATCH"></template>
<label class="block font-mono text-xs">PRODUCT NAME<input name="product_name" :value="editing ? product.product_name : {{ Illuminate\Support\Js::from(old('_product_form') === 'create' ? old('product_name', '') : '') }}" required maxlength="200" class="mt-2 w-full border border-white/30 bg-black px-3 py-3 text-white"></label>
<label class="block font-mono text-xs">DESCRIPTION<textarea name="description" :value="editing ? product.description : {{ Illuminate\Support\Js::from(old('_product_form') === 'create' ? old('description', '') : '') }}" class="mt-2 w-full border border-white/30 bg-black px-3 py-3 text-white"></textarea></label>
<div class="grid grid-cols-2 gap-4"><label class="font-mono text-xs">CATEGORY<select name="category_id" required class="mt-2 w-full border border-white/30 bg-black px-3 py-3"><option value="">Select</option>@foreach($categories as $category)<option value="{{ $category->category_id }}" :selected="editing ? product.category_id=={{ $category->category_id }} : {{ Illuminate\Support\Js::from(old('_product_form') === 'create' && (string) old('category_id') === (string) $category->category_id) }}">{{ $category->category_name }}</option>@endforeach</select></label><label class="font-mono text-xs">STATUS<select name="status" class="mt-2 w-full border border-white/30 bg-black px-3 py-3"><option value="AVAILABLE" :selected="editing ? product.status==='AVAILABLE' : {{ Illuminate\Support\Js::from(old('_product_form') !== 'create' || old('status', 'AVAILABLE') === 'AVAILABLE') }}">AVAILABLE</option><option value="UNAVAILABLE" :selected="editing ? product.status==='UNAVAILABLE' : {{ Illuminate\Support\Js::from(old('_product_form') === 'create' && old('status') === 'UNAVAILABLE') }}">UNAVAILABLE</option></select></label></div>
<label class="block font-mono text-xs">IMAGE<input type="file" name="image" accept="image/*" class="mt-2 w-full"></label>
<div><div class="flex justify-between font-mono text-xs"><span>VARIANTS</span><button type="button" @click="variants.push({size:'One Size',sku:'',price:'',stock_quantity:0})" class="underline">+ ADD SIZE</button></div><template x-for="(variant,index) in variants" :key="index"><div class="mt-3 grid grid-cols-[1fr_1fr_1fr_70px] gap-2"><input type="hidden" :name="`variants[${index}][variant_id]`" :value="variant.variant_id||''"><select :name="`variants[${index}][size]`" x-model="variant.size" required class="border border-white/30 bg-black px-2 py-2 text-xs"><option>SMALL</option><option>MEDIUM</option><option>LARGE</option><option>XLARGE</option><option>XXLARGE</option><option>One Size</option></select><input :name="`variants[${index}][sku]`" x-model="variant.sku" required maxlength="100" placeholder="SKU" class="border border-white/30 bg-black px-2 py-2 text-xs"><input type="number" step=".01" min="0" :name="`variants[${index}][price]`" x-model="variant.price" required placeholder="Price" class="border border-white/30 bg-black px-2 py-2 text-xs"><input type="number" min="0" step="1" :name="`variants[${index}][stock_quantity]`" x-model="variant.stock_quantity" required placeholder="Stock" class="border border-white/30 bg-black px-2 py-2 text-xs"></div></template></div>
<button class="w-full border border-white px-5 py-3 font-mono text-xs hover:bg-white hover:text-black" x-text="editing?'SAVE PRODUCT':'ADD PRODUCT'"></button>
</form>
<template x-if="editing"><form :action="'{{ url('/admin/products') }}/'+product.product_id" method="POST" class="mt-3">@csrf @method('DELETE')<button class="w-full border border-red-400/60 py-3 font-mono text-xs text-red-300">DELETE PRODUCT</button></form></template>
</div></div>
</div>
@endsection
