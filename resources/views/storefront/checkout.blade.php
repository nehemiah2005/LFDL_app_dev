<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CHECKOUT — LIVE FAST, DIE LAST.</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;600;700&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-lfdl-black text-lfdl-white selection:bg-lfdl-white selection:text-lfdl-black">

    {{-- Dedicated Checkout Header --}}
    <header class="w-full bg-lfdl-black text-lfdl-white border-b border-lfdl-white/40">
        <div class="max-w-6xl mx-auto px-6 sm:px-10 py-6 flex items-center gap-6">
            <a href="{{ route('home') }}" class="font-display text-xl sm:text-2xl leading-[0.88] tracking-tighter uppercase hover:opacity-80 transition">
                LIVE FAST,<br>
                DIE LAST.
            </a>

            <span class="h-10 w-1px bg-lfdl-white/70"></span>

            <h1 class="font-mono text-lg sm:text-xl font-bold tracking-[0.06em]">
                Checkout
            </h1>
        </div>
    </header>

    {{-- Main Checkout Content --}}
    <main
        x-data="{
            editingAddress: {{ $defaultAddress ? 'false' : 'true' }},
            selectedAddressId: {{ $defaultAddress->address_id ?? 'null' }},
            paymentMethod: '{{ old('payment_method', 'COD') }}'
        }"
        class="flex-1 w-full max-w-5xl mx-auto px-6 sm:px-10 py-8 font-mono"
    >
        @if ($errors->any())
            <div class="mb-6 border border-red-500 bg-red-950/60 px-4 py-3 text-xs text-red-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <input type="hidden" name="payment_method" :value="paymentMethod">
            <template x-if="!editingAddress && selectedAddressId">
                <input type="hidden" name="address_id" :value="selectedAddressId">
            </template>

            {{-- Card 1: Delivery Address --}}
            <section class="bg-[#E5E5E5] text-lfdl-black p-6 sm:px-8 sm:py-6">
                <h2 class="text-xs sm:text-sm font-bold tracking-[0.04em] mb-4">
                    Delivery address
                </h2>

                {{-- Saved Address Display --}}
                @if($defaultAddress)
                    <div x-show="!editingAddress" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-[11px]">
                        <div class="font-bold leading-relaxed shrink-0">
                            <p>{{ $defaultAddress->recipient_name }}</p>
                            <p>{{ $defaultAddress->phone_number }}</p>
                        </div>

                        <p class="text-lfdl-black/90 flex-1 sm:px-6">
                            {{ implode(', ', array_filter([$defaultAddress->street, $defaultAddress->barangay, $defaultAddress->city, $defaultAddress->region ?: $defaultAddress->province])) }}
                        </p>

                        <button type="button"
                                @click="editingAddress = true"
                                class="self-start sm:self-center bg-lfdl-black text-lfdl-white px-4 py-1.5 text-[10px] font-bold tracking-[0.08em] hover:opacity-80 transition cursor-pointer">
                            Change
                        </button>
                    </div>
                @endif

                {{-- New / Edit Delivery Address Form --}}
                <div x-show="editingAddress" x-transition class="space-y-4 text-[11px]">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold mb-1">Recipient Name</label>
                            <input type="text" name="recipient_name" value="{{ old('recipient_name', $defaultAddress->recipient_name ?? auth()->user()->name) }}"
                                   class="w-full h-8 px-2.5 bg-white border border-black/40 text-xs focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Mobile Number</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number', $defaultAddress->phone_number ?? auth()->user()->phone_number) }}"
                                   class="w-full h-8 px-2.5 bg-white border border-black/40 text-xs focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold mb-1">House Number / Street</label>
                        <input type="text" name="street" value="{{ old('street', $defaultAddress->street ?? '') }}"
                               class="w-full h-8 px-2.5 bg-white border border-black/40 text-xs focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold mb-1">Barangay</label>
                            <input type="text" name="barangay" value="{{ old('barangay', $defaultAddress->barangay ?? '') }}"
                                   class="w-full h-8 px-2.5 bg-white border border-black/40 text-xs focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-bold mb-1">City / Municipality</label>
                            <input type="text" name="city" value="{{ old('city', $defaultAddress->city ?? '') }}"
                                   class="w-full h-8 px-2.5 bg-white border border-black/40 text-xs focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-bold mb-1">Region</label>
                            <input type="text" name="region" value="{{ old('region', $defaultAddress->region ?? $defaultAddress->province ?? '') }}"
                                   class="w-full h-8 px-2.5 bg-white border border-black/40 text-xs focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Postal Code</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code', $defaultAddress->postal_code ?? '') }}"
                                   class="w-full h-8 px-2.5 bg-white border border-black/40 text-xs focus:outline-none">
                        </div>
                    </div>

                    @if($defaultAddress)
                        <div class="flex justify-end">
                            <button type="button"
                                    @click="editingAddress = false"
                                    class="underline text-[10px] font-bold hover:opacity-70 cursor-pointer">
                                Use saved address
                            </button>
                        </div>
                    @endif
                </div>
            </section>

            {{-- Card 2: Items Ordered --}}
            <section class="bg-[#E5E5E5] text-lfdl-black">
                <div class="p-6 sm:px-8 sm:pt-6 sm:pb-10">
                    {{-- Table Column Headers --}}
                    <div class="grid grid-cols-12 items-center text-[11px] mb-5">
                        <h2 class="col-span-6 text-xs sm:text-sm font-bold tracking-[0.04em]">
                            Items Ordered
                        </h2>
                        <span class="col-span-2 text-center text-black/75">Price</span>
                        <span class="col-span-2 text-center text-black/75">Quantity</span>
                        <span class="col-span-2 text-right text-black/75">Item Subtotal</span>
                    </div>

                    {{-- Ordered Items Rows --}}
                    <div class="space-y-4">
                        @foreach($cart->items as $item)
                            @php
                                $unitPrice = (float) $item->variant->price;
                                $lineTotal = $unitPrice * $item->quantity;
                            @endphp
                            <div class="grid grid-cols-12 items-center gap-2 text-[11px]">
                                <div class="col-span-6 flex items-center gap-4">
                                    <div class="w-16 h-12 bg-black/15 shrink-0 overflow-hidden">
                                        @if($item->variant->product->image)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($item->variant->product->image) }}"
                                                 alt="{{ $item->variant->product->product_name }}"
                                                 class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold uppercase tracking-[0.04em]">
                                            {{ $item->variant->product->product_name }}
                                        </p>
                                        <p class="text-[10px] text-black/65 uppercase">
                                            Size: {{ $item->variant->size }}
                                        </p>
                                    </div>
                                </div>

                                <div class="col-span-2 text-center">
                                    ₱{{ number_format($unitPrice, 2) }}
                                </div>

                                <div class="col-span-2 text-center">
                                    {{ $item->quantity }}
                                </div>

                                <div class="col-span-2 text-right font-bold">
                                    ₱{{ number_format($lineTotal, 2) }} PHP
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Shipping Date & Order Total Footer Strip --}}
                <div class="border-t border-black/40 px-6 sm:px-8 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px]">
                    <p>
                        <span class="font-bold">Shipping Date:</span>
                        <span class="text-black/80">{{ $shippingWindow }}</span>
                    </p>

                    <p>
                        <span>Order Total ({{ $totalQty }} {{ Str::plural('item', $totalQty) }}):</span>
                        <span class="font-bold ml-1">₱{{ number_format($subtotal, 2) }} PHP</span>
                    </p>
                </div>
            </section>

            {{-- Card 3: Payment Method & Place Order --}}
            <section class="bg-[#E5E5E5] text-lfdl-black p-6 sm:px-8 sm:py-6">
                <h2 class="text-xs sm:text-sm font-bold tracking-[0.04em] mb-4">
                    Payment Method
                </h2>

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                    {{-- Payment Selector Buttons --}}
                    <div class="w-full space-y-4">
                        <div class="grid grid-cols-2 gap-3 max-w-sm w-full">
                            <button type="button"
                                    @click="paymentMethod = 'COD'"
                                    :class="paymentMethod === 'COD' ? 'bg-lfdl-black text-lfdl-white border-lfdl-black' : 'bg-transparent text-lfdl-black border-black/50 hover:border-lfdl-black'"
                                    class="py-2.5 px-3 border text-[11px] font-bold tracking-[0.04em] transition cursor-pointer">
                                Cash on Delivery
                            </button>

                            <button type="button"
                                    @click="paymentMethod = 'GCASH'"
                                    :class="paymentMethod === 'GCASH' ? 'bg-lfdl-black text-lfdl-white border-lfdl-black' : 'bg-transparent text-lfdl-black border-black/50 hover:border-lfdl-black'"
                                    class="py-2.5 px-3 border text-[11px] font-bold tracking-[0.08em] uppercase transition cursor-pointer">
                                GCASH
                            </button>
                        </div>

                        <div x-show="paymentMethod === 'GCASH'" x-cloak class="w-full max-w-sm space-y-4">
                            <div class="space-y-2 text-center">
                                <p class="text-[11px] font-bold">Scan to pay with GCash</p>
                                <img src="{{ asset('images/gcash-qr.jpg') }}"
                                     alt="GCash payment QR code"
                                     class="mx-auto w-full max-w-[320px] border border-black/20"
                                     loading="lazy">
                                <p class="text-[11px]">Send <span class="font-bold">₱{{ number_format($subtotal, 2) }} PHP</span></p>
                                <p class="text-[10px]">Transfer fees may apply. Upload your payment receipt below.</p>
                            </div>

                            <div>
                                <label for="gcash_receipt" class="block text-[11px] font-bold">
                                    Upload GCash payment receipt <span class="text-red-700">*</span>
                                </label>
                                <input id="gcash_receipt"
                                       name="gcash_receipt"
                                       type="file"
                                       accept="image/jpeg,image/png,image/webp"
                                       :required="paymentMethod === 'GCASH'"
                                       class="mt-2 block w-full text-[11px] file:mr-3 file:border file:border-lfdl-black file:bg-transparent file:px-3 file:py-2 file:font-mono file:text-[10px]">
                                <p class="mt-2 text-[10px]">JPG, PNG, or WebP; maximum 4 MB. Your payment will remain pending until an admin verifies the receipt.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Place Order Submit Button --}}
                    <button type="submit"
                            class="self-end bg-lfdl-black text-lfdl-white px-7 py-3 text-xs font-bold tracking-[0.08em] hover:opacity-85 transition cursor-pointer">
                        Place Order
                    </button>
                </div>
            </section>
        </form>
    </main>

    <x-footer />

</body>
</html>