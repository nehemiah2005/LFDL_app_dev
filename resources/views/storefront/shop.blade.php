@extends('layouts.app')

@section('title', 'SHOP — LIVE FAST, DIE LAST.')

@section('content')
<section class="max-w-7xl mx-auto px-6 sm:px-10 pt-4 pb-16">
    <div class="flex flex-col md:flex-row gap-10 lg:gap-14 items-start">

        {{-- Left Category Sidebar --}}
        <aside class="w-full md:w-36 shrink-0">
            <ul class="flex md:flex-col flex-wrap gap-x-5 gap-y-3.5 font-mono text-[11px] font-bold tracking-[0.15em] uppercase md:text-center">
                <li>
                    <a href="{{ route('shop', ['category' => 'NEW']) }}"
                       class="{{ $activeFilter === 'NEW' ? 'text-lfdl-white underline underline-offset-4' : 'text-lfdl-muted hover:text-lfdl-white' }} transition">
                        NEW
                    </a>
                </li>
                <li>
                    <a href="{{ route('shop', ['category' => 'ALL']) }}"
                       class="{{ $activeFilter === 'ALL' ? 'text-lfdl-white underline underline-offset-4' : 'text-lfdl-muted hover:text-lfdl-white' }} transition">
                        ALL
                    </a>
                </li>

                @foreach($categories as $category)
                    @php
                        $catUpper = strtoupper($category->category_name);
                    @endphp
                    <li>
                        <a href="{{ route('shop', ['category' => $catUpper]) }}"
                           class="{{ $activeFilter === $catUpper ? 'text-lfdl-white underline underline-offset-4' : 'text-lfdl-muted hover:text-lfdl-white' }} transition">
                            {{ $catUpper }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>

        {{-- 4-Column Product Grid --}}
        <div class="flex-1 w-full">
            @if($products->isEmpty())
                <div class="border border-lfdl-border py-20 text-center font-mono text-xs tracking-widest uppercase text-lfdl-muted">
                    NO ITEMS AVAILABLE IN THIS CATEGORY YET.
                </div>
            @else
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-10">
                    @foreach($products as $product)
                        @php
                            $minPrice = $product->variants->min('price') ?? 0;
                            $totalStock = $product->variants->sum('stock_quantity');
                        @endphp

                        <a href="{{ route('shop.show', $product->product_id) }}" class="group block">
                            {{-- Tall 3:4 Editorial Product Photo --}}
                            <div class="relative w-full aspect-3/4 bg-lfdl-surface overflow-hidden mb-3.5">
                                @if($product->image)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($product->image) }}"
                                         alt="{{ $product->product_name }}"
                                         class="w-full h-full object-cover object-center group-hover:scale-[1.03] transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center border border-lfdl-border font-mono text-[10px] tracking-widest uppercase text-lfdl-muted">
                                        NO IMAGE
                                    </div>
                                @endif

                                @if($totalStock <= 0)
                                    <span class="absolute top-2.5 left-2.5 bg-lfdl-black/90 border border-lfdl-white/40 px-2 py-0.5 font-mono text-[10px] tracking-widest uppercase text-lfdl-white">
                                        SOLD OUT
                                    </span>
                                @endif
                            </div>

                            {{-- Monospace Title & Price --}}
                            <h2 class="font-mono text-xs tracking-[0.06em] text-lfdl-white group-hover:text-lfdl-muted transition truncate">
                                {{ $product->product_name }}
                            </h2>
                            <p class="mt-1.5 font-mono text-[11px] tracking-[0.08em] text-lfdl-white/90">
                                ₱{{ number_format((float) $minPrice, 2) }} PHP
                            </p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</section>
@endsection
