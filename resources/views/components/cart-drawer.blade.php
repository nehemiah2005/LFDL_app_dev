<div
    x-data="{ open: {{ session('open_cart') ? 'true' : 'false' }} }"
    @open-cart.window="open = true"
    @keydown.escape.window="open = false"
    x-cloak
>
    {{-- Backdrop Overlay --}}
    <div
        x-show="open"
        x-transition.opacity
        @click="open = false"
        class="fixed inset-0 z-40 bg-black/70 backdrop-blur-[1px]"
    ></div>

    {{-- Right Slide-Over Panel --}}
    <aside
        x-show="open"
        x-transition:enter="transform transition ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transform transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed top-0 right-0 z-50 h-full w-full max-w-md bg-[#FDF8F8] text-lfdl-black shadow-2xl flex flex-col justify-between p-6 sm:p-8"
    >
        @if($drawerCartItems->isEmpty())
            {{-- Top Close Button --}}
            <div class="flex justify-end">
                <button type="button" @click="open = false" aria-label="Close cart" class="p-1 text-lfdl-black hover:opacity-60 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Empty State (Centered) --}}
            <div class="my-auto text-center px-4">
                <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-lfdl-black">
                    Your cart is empty
                </h2>

                <div class="mt-5">
                    <a href="{{ route('shop') }}"
                       @click="open = false"
                       class="inline-block bg-lfdl-black text-lfdl-white font-mono text-[11px] font-bold tracking-[0.14em] px-6 py-3 hover:opacity-85 transition">
                        Continue shopping?
                    </a>
                </div>

                @guest
                    <div class="mt-8">
                        <p class="font-serif text-base font-bold text-lfdl-black">
                            Have an account?
                        </p>
                        <p class="mt-1 font-mono text-[11px] tracking-[0.06em] text-lfdl-black/80">
                            <a href="{{ route('login') }}" class="underline underline-offset-4 hover:opacity-70">Sign in</a> to check out faster
                        </p>
                    </div>
                @endguest
            </div>

            <div class="h-6"></div>
        @else
            {{-- Populated Header --}}
            <div>
                <div class="flex items-center justify-between pb-4">
                    <h2 class="font-serif text-xl sm:text-2xl font-bold tracking-tight text-lfdl-black">
                        Shopping cart
                    </h2>
                    <button type="button" @click="open = false" aria-label="Close cart" class="p-1 text-lfdl-black hover:opacity-60 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Column Labels --}}
                <div class="flex items-center justify-between font-mono text-[10px] tracking-0.1em text-lfdl-black/75 pb-2 border-b border-black/15">
                    <span>Product</span>
                    <span>Total</span>
                </div>

                {{-- Cart Items List --}}
                <div class="mt-4 space-y-5 max-h-[62vh] overflow-y-auto pr-1">
                    @foreach($drawerCartItems as $item)
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3.5">
                                {{-- Product Thumbnail --}}
                                <div class="w-20 h-16 bg-black/10 shrink-0 overflow-hidden">
                                    @if($item->image)
                                        <img src="{{ $item->image }}"
                                             alt="{{ $item->product_name }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center font-mono text-[9px] uppercase text-black/50">
                                            LFDL
                                        </div>
                                    @endif
                                </div>

                                {{-- Product Info & Quantity Controls --}}
                                <div class="font-mono">
                                    <h3 class="text-[11px] font-bold tracking-[0.06em] uppercase text-lfdl-black">
                                        {{ $item->product_name }}
                                    </h3>
                                    <p class="mt-0.5 text-[10px] tracking-[0.06em] text-lfdl-black/80">
                                        ₱{{ number_format($item->price, 2) }} PHP
                                        @if($item->size)
                                            <span class="text-black/50">/ {{ strtoupper($item->size) }}</span>
                                        @endif
                                    </p>

                                    {{-- Stepper + Trash --}}
                                    <div class="mt-2.5 flex items-center gap-2.5">
                                        <div class="inline-flex items-center border border-black/40 bg-white">
                                            <form action="{{ route('cart.update', $item->variant_id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="decrement">
                                                <button type="submit" class="w-6 h-6 flex items-center justify-center text-xs hover:bg-black hover:text-white transition">
                                                    -
                                                </button>
                                            </form>

                                            <span class="w-7 text-center text-[11px] font-bold">
                                                {{ $item->quantity }}
                                            </span>

                                            <form action="{{ route('cart.update', $item->variant_id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="increment">
                                                <button type="submit" class="w-6 h-6 flex items-center justify-center text-xs hover:bg-black hover:text-white transition">
                                                    +
                                                </button>
                                            </form>
                                        </div>

                                        {{-- Remove Item Button --}}
                                        <form action="{{ route('cart.remove', $item->variant_id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Remove item" class="text-black/70 hover:text-black transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Right-Aligned Line Total --}}
                            <div class="font-mono text-[11px] font-bold tracking-[0.06em] text-lfdl-black shrink-0">
                                ₱{{ number_format($item->total, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Footer Subtotal & Checkout CTA --}}
            <div class="pt-4 border-t border-black/15 font-mono">
                <div class="flex items-center justify-between text-[11px] tracking-[0.06em] text-lfdl-black mb-3.5">
                    <span>Subtotal ({{ $drawerCartCount }} {{ Str::plural('item', $drawerCartCount) }}):</span>
                    <span class="font-bold">₱{{ number_format($drawerCartSubtotal, 2) }} PHP</span>
                </div>

                <a href="{{ route('checkout') }}"
                   class="block w-full py-3.5 bg-lfdl-black text-lfdl-white text-center text-xs font-bold tracking-[0.22em] uppercase hover:opacity-85 transition">
                    CHECK OUT
                </a>
            </div>
        @endif
    </aside>
</div>