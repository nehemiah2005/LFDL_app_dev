@extends('layouts.app')

@section('title', 'ORDER #' . str_pad($order->order_id, 5, '0', STR_PAD_LEFT) . ' — LIVE FAST, DIE LAST.')

@section('content')
@php
    $shipmentStatus = strtoupper($order->shipment->shipment_status ?? 'PREPARING');
    $steps = ['PREPARING', 'SHIPPED', 'IN TRANSIT', 'DELIVERED'];
    $currentStepIndex = array_search($shipmentStatus, $steps, true);
    if ($currentStepIndex === false) {
        $currentStepIndex = 0;
    }

    $paymentLabels = [
        'COD' => 'Cash on Delivery',
        'ONLINE_BANKING' => 'Online Banking',
        'GCASH' => 'GCASH',
    ];
    $methodKey = strtoupper($order->payment->payment_method ?? 'COD');
    $methodLabel = $paymentLabels[$methodKey] ?? $methodKey;
@endphp

<div class="w-full border-t border-lfdl-white/40">
    <section class="max-w-5xl mx-auto px-6 sm:px-10 py-10 font-mono space-y-6">

        {{-- Top Banner: Order Confirmed & Tracking Status --}}
        <div class="bg-[#E5E5E5] text-lfdl-black p-6 sm:px-8 sm:py-7">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-black/30">
                <div>
                    <p class="text-[10px] font-bold tracking-[0.18em] uppercase text-black/65">
                        ORDER CONFIRMED
                    </p>
                    <h1 class="mt-1 text-xl sm:text-2xl font-bold tracking-[0.06em]">
                        Order #{{ str_pad($order->order_id, 5, '0', STR_PAD_LEFT) }}
                    </h1>
                    <p class="mt-1 text-[11px] text-black/75">
                        Placed on {{ $order->order_date?->format('M d, Y · h:i A') ?? now()->format('M d, Y') }}
                    </p>
                </div>

                <div class="sm:text-right space-y-1">
                    <span class="inline-block bg-lfdl-black text-lfdl-white px-3 py-1 text-[10px] font-bold tracking-[0.15em] uppercase">
                        {{ $shipmentStatus }}
                    </span>
                    @if(!empty($order->shipment?->tracking_number))
                        <p class="text-[11px] font-bold">
                            Tracking #: {{ $order->shipment->tracking_number }}
                        </p>
                    @endif
                </div>
            </div>

            {{-- 4-Step Shipment Progress Bar --}}
            <div class="pt-6">
                <div class="grid grid-cols-4 gap-2">
                    @foreach($steps as $index => $step)
                        @php
                            $completed = $index <= $currentStepIndex;
                        @endphp
                        <div>
                            <div class="h-1.5 w-full {{ $completed ? 'bg-lfdl-black' : 'bg-black/20' }}"></div>
                            <p class="mt-2 text-[9px] sm:text-[10px] font-bold tracking-[0.08em] uppercase {{ $completed ? 'text-lfdl-black' : 'text-black/45' }}">
                                {{ $step }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Middle Grid: Delivery Details & Payment Summary --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Delivery Address Card --}}
            <div class="bg-[#E5E5E5] text-lfdl-black p-6 sm:px-8">
                <h2 class="text-xs sm:text-sm font-bold tracking-[0.04em] mb-3">
                    Delivery Address
                </h2>
                <div class="text-[11px] leading-relaxed space-y-1">
                    <p class="font-bold">{{ $order->address->recipient_name ?? $order->account->name }}</p>
                    <p>{{ $order->address->phone_number ?? $order->account->phone_number }}</p>
                    <p class="text-black/85 pt-1">
                        {{ implode(', ', array_filter([
                            $order->address->street ?? '',
                            $order->address->barangay ?? '',
                            $order->address->city ?? '',
                            $order->address->region ?? $order->address->province ?? '',
                            $order->address->postal_code ?? '',
                        ])) }}
                    </p>
                </div>
            </div>

            {{-- Payment & Order Status Card --}}
            <div class="bg-[#E5E5E5] text-lfdl-black p-6 sm:px-8">
                <h2 class="text-xs sm:text-sm font-bold tracking-[0.04em] mb-3">
                    Payment &amp; Fulfillment
                </h2>
                <div class="text-[11px] space-y-2">
                    <div class="flex justify-between">
                        <span class="text-black/70">Payment Method:</span>
                        <span class="font-bold">{{ $methodLabel }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-black/70">Payment Status:</span>
                        <span class="font-bold uppercase">{{ $order->payment->payment_status ?? 'PENDING' }}</span>
                    </div>
                    @if(($order->payment->payment_method ?? null) === 'GCASH' && $order->payment->proof_image)
                        <p class="pt-1 text-[10px] text-black/70">GCash receipt submitted. Payment is pending admin verification.</p>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-black/70">Order Status:</span>
                        <span class="font-bold uppercase">{{ $order->order_status }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-black/70">Courier:</span>
                        <span class="font-bold">{{ $order->shipment->courier ?? 'Standard Local Courier' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Card: Items Summary --}}
        <div class="bg-[#E5E5E5] text-lfdl-black">
            <div class="p-6 sm:px-8">
                <h2 class="text-xs sm:text-sm font-bold tracking-[0.04em] mb-5">
                    Items Ordered
                </h2>

                <div class="space-y-4">
                    @foreach($order->items as $item)
                        @php
                            $lineSubtotal = (float) $item->price * $item->quantity;
                        @endphp
                        <div class="flex items-center justify-between gap-4 text-[11px]">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-12 bg-black/15 shrink-0 overflow-hidden">
                                    @if($item->variant?->product?->image)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($item->variant->product->image) }}"
                                             alt="{{ $item->variant->product->product_name }}"
                                             class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold uppercase">
                                        {{ $item->variant->product->product_name ?? 'Product' }}
                                    </p>
                                    <p class="text-[10px] text-black/70 uppercase">
                                        Size: {{ $item->variant->size ?? 'N/A' }} &middot; Qty: {{ $item->quantity }}
                                    </p>
                                </div>
                            </div>

                            <div class="font-bold shrink-0">
                                ₱{{ number_format($lineSubtotal, 2) }} PHP
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="border-t border-black/40 px-6 sm:px-8 py-4 flex items-center justify-between text-xs">
                <span class="font-bold">Total Paid / Due:</span>
                <span class="font-bold">₱{{ number_format((float) $order->total_amount, 2) }} PHP</span>
            </div>
        </div>

        {{-- Bottom Navigation Actions --}}
        <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4">
            <a href="{{ route('orders.index') }}"
               class="w-full sm:w-auto text-center px-6 py-3 border border-lfdl-white text-xs font-bold tracking-[0.14em] uppercase text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition">
                VIEW ALL MY ORDERS
            </a>

            <a href="{{ route('shop') }}"
               class="w-full sm:w-auto text-center px-6 py-3 bg-lfdl-white text-lfdl-black text-xs font-bold tracking-[0.14em] uppercase hover:opacity-85 transition">
                CONTINUE SHOPPING
            </a>
        </div>
    </section>
</div>
@endsection