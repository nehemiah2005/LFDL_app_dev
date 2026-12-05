@extends('layouts.app')

@section('title', 'MY ORDERS — LIVE FAST, DIE LAST.')

@section('content')
<div class="w-full border-t border-lfdl-white/40">
    <section class="max-w-5xl mx-auto px-6 sm:px-10 py-10 font-mono">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-[0.06em] text-lfdl-white">
                    My Orders
                </h1>
                <p class="mt-1 text-xs text-lfdl-muted">
                    Signed in as {{ auth()->user()->name }} ({{ auth()->user()->email }})
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="px-4 py-2 border border-lfdl-white/70 text-[11px] font-bold tracking-[0.14em] uppercase text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition cursor-pointer">
                    SIGN OUT
                </button>
            </form>
        </div>

        @if($orders->isEmpty())
            <div class="border border-lfdl-border py-16 text-center space-y-4">
                <p class="text-xs tracking-widest uppercase text-lfdl-muted">
                    YOU HAVEN'T PLACED ANY ORDERS YET.
                </p>
                <a href="{{ route('shop') }}"
                   class="inline-block px-6 py-2.5 bg-lfdl-white text-lfdl-black text-xs font-bold tracking-[0.15em] uppercase">
                    SHOP NOW
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($orders as $order)
                    <a href="{{ route('orders.confirmation', $order->order_id) }}"
                       class="block bg-[#E5E5E5] text-lfdl-black p-5 sm:px-7 hover:opacity-95 transition">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div>
                                <p class="font-bold">
                                    Order #{{ str_pad($order->order_id, 5, '0', STR_PAD_LEFT) }}
                                </p>
                                <p class="text-[11px] text-black/70 mt-0.5">
                                    {{ $order->order_date?->format('M d, Y') }} &middot; {{ $order->items->sum('quantity') }} {{ Str::plural('item', $order->items->sum('quantity')) }}
                                </p>
                            </div>

                            <div class="flex items-center gap-4">
                                <span class="bg-lfdl-black text-lfdl-white px-2.5 py-1 text-[10px] font-bold tracking-[0.12em] uppercase">
                                    {{ $order->shipment->shipment_status ?? $order->order_status }}
                                </span>
                                <span class="font-bold">
                                    ₱{{ number_format((float) $order->total_amount, 2) }} PHP
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection