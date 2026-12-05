@extends('layouts.app')

@section('title', strtoupper($product->product_name) . ' — LIVE FAST, DIE LAST.')

@section('content')
@php
    $variantsData = $product->variants->map(fn ($v) => [
        'id' => $v->variant_id,
        'size' => strtoupper($v->size),
        'price' => (float) $v->price,
        'stock' => (int) $v->stock_quantity,
        'sku' => $v->sku,
    ])->values();

    $defaultVariant = $variantsData->firstWhere('stock', '>', 0) ?? $variantsData->first();
    $mainImage = $product->image ? \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($product->image) : null;
@endphp

<section
    x-data="{
        variants: {{ Js::from($variantsData) }},
        selectedId: {{ $defaultVariant['id'] ?? 'null' }},
        qty: 1,
        guideOpen: false,
        activeImage: {{ Js::from($mainImage) }},
        get current() {
            return this.variants.find(v => v.id === this.selectedId) || { id: null, size: '', price: 0, stock: 0 };
        },
        selectVariant(id) {
            this.selectedId = id;
            if (this.qty > this.current.stock && this.current.stock > 0) {
                this.qty = this.current.stock;
            }
            if (this.qty < 1) this.qty = 1;
        },
        formatPrice(val) {
            return '₱' + Number(val).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' PHP';
        }
    }"
    class="max-w-7xl mx-auto px-6 sm:px-10 pt-4 pb-16"
>
    {{-- Main Two-Column Product Stage --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

        {{-- Left Column: White Product Box + Square Thumbnails --}}
        <div class="lg:col-span-7">
            <div class="w-full aspect-16/11 bg-lfdl-white rounded-xl overflow-hidden flex items-center justify-center p-6">
                <template x-if="activeImage">
                    <img :src="activeImage" alt="{{ $product->product_name }}" class="max-h-full max-w-full object-contain">
                </template>
                <template x-if="!activeImage">
                    <span class="font-mono text-xs tracking-widest uppercase text-lfdl-black/50">NO PRODUCT IMAGE</span>
                </template>
            </div>

            {{-- Gallery Thumbnails Row --}}
            @if($mainImage)
                <div class="mt-4 grid grid-cols-4 gap-3 max-w-md">
                    <button type="button"
                            @click="activeImage = '{{ $mainImage }}'"
                            :class="activeImage === '{{ $mainImage }}' ? 'border-lfdl-white' : 'border-transparent opacity-60 hover:opacity-100'"
                            class="aspect-square bg-lfdl-surface border overflow-hidden transition">
                        <img src="{{ $mainImage }}" alt="{{ $product->product_name }}" class="w-full h-full object-cover">
                    </button>
                </div>
            @endif
        </div>

        {{-- Right Column: Specs, Size Picker, Description Accordion, Quantity & Add to Cart --}}
        <div class="lg:col-span-5 font-mono">
            <h1 class="text-xl sm:text-2xl font-bold tracking-[0.08em] uppercase text-lfdl-white">
                {{ $product->product_name }}
            </h1>

            <p class="mt-2.5 text-sm tracking-widest text-lfdl-white/95" x-text="formatPrice(current.price)">
                ₱{{ number_format($defaultVariant['price'] ?? 0, 2) }} PHP
            </p>

            {{-- Size Selector --}}
            <div class="mt-6">
                <span class="block text-[11px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-2.5">
                    SIZE
                </span>

                <div class="flex flex-wrap gap-2">
                    <template x-for="variant in variants" :key="variant.id">
                        <button type="button"
                                @click="selectVariant(variant.id)"
                                :disabled="variant.stock <= 0"
                                :class="{
                                    'bg-lfdl-white text-lfdl-black border-lfdl-white': selectedId === variant.id,
                                    'bg-transparent text-lfdl-white border-lfdl-white/70 hover:border-lfdl-white': selectedId !== variant.id && variant.stock > 0,
                                    'opacity-35 line-through cursor-not-allowed border-lfdl-border text-lfdl-muted': variant.stock <= 0
                                }"
                                class="px-3.5 py-1.5 border text-[11px] font-bold tracking-[0.12em] uppercase transition"
                                x-text="variant.size">
                        </button>
                    </template>
                </div>
            </div>

            {{-- Collapsible Description & Size Guide --}}
            <div class="mt-6">
                <button type="button"
                        @click="guideOpen = !guideOpen"
                        class="flex items-center gap-2 text-[11px] font-bold tracking-[0.14em] uppercase text-lfdl-white hover:text-lfdl-muted transition">
                    <span>DESCRIPTION &amp; SIZE GUIDE</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="guideOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="guideOpen" x-transition class="mt-3 text-xs font-sans leading-relaxed text-lfdl-muted space-y-2 border-l border-lfdl-border pl-3">
                    <p>{{ $product->description ?: 'Built for late-night fixed gear runs and everyday street wear.' }}</p>
                    <p class="font-mono text-[11px] text-lfdl-white/80">
                        Available Stock: <span x-text="current.stock"></span> pcs
                    </p>
                </div>
            </div>

            {{-- Add to Cart Form --}}
            <form action="{{ route ('cart.add') }}" method="POST" class="mt-6">
                @csrf
                <input type="hidden" name="variant_id" :value="selectedId">

                {{-- Quantity Stepper --}}
                <div>
                    <label class="block text-[11px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-2">
                        QUANTITY:
                    </label>
                    <div class="inline-flex items-center border border-lfdl-white/70">
                        <button type="button"
                                @click="if (qty > 1) qty--"
                                class="w-8 h-7 flex items-center justify-center text-xs text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition">
                            -
                        </button>
                        <input type="number"
                               name="quantity"
                               x-model.number="qty"
                               min="1"
                               :max="current.stock"
                               readonly
                               class="w-9 h-7 bg-transparent text-center text-xs text-lfdl-white focus:outline-none">
                        <button type="button"
                                @click="if (qty < current.stock) qty++"
                                class="w-8 h-7 flex items-center justify-center text-xs text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition">
                            +
                        </button>
                    </div>
                </div>

                {{-- Full-Width Outlined Add to Cart Button --}}
                <button type="submit"
                        :disabled="current.stock <= 0 || !selectedId"
                        class="mt-6 w-full py-3 border border-lfdl-white/80 text-[11px] font-bold tracking-[0.18em] uppercase text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black disabled:opacity-40 disabled:cursor-not-allowed transition">
                    <span x-text="current.stock > 0 ? 'ADD TO CART' : 'OUT OF STOCK'">ADD TO CART</span>
                </button>
            </form>
        </div>
    </div>

    {{-- "You may also like:" 4-Column Recommendations --}}
    @if($relatedProducts->isNotEmpty())
        <div class="mt-16">
            <h2 class="font-mono text-xs font-bold tracking-[0.08em] text-lfdl-white mb-5">
                You may also like:
            </h2>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-8">
                @foreach($relatedProducts as $related)
                    @php
                        $relPrice = $related->variants->min('price') ?? 0;
                    @endphp
                    <a href="{{ route('shop.show', $related->product_id) }}" class="group block">
                        <div class="w-full aspect-3/4 bg-lfdl-surface overflow-hidden mb-3">
                            @if($related->image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($related->image) }}"
                                     alt="{{ $related->product_name }}"
                                     class="w-full h-full object-cover object-center group-hover:scale-[1.03] transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center border border-lfdl-border font-mono text-[10px] tracking-widest uppercase text-lfdl-muted">
                                    NO IMAGE
                                </div>
                            @endif
                        </div>
                        <h3 class="font-mono text-[11px] tracking-[0.06em] uppercase text-lfdl-white group-hover:text-lfdl-muted transition truncate">
                            {{ $related->product_name }}
                        </h3>
                        <p class="mt-1 font-mono text-[10px] tracking-[0.08em] text-lfdl-white/90">
                            ₱{{ number_format((float) $relPrice, 2) }} PHP
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection