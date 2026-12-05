@extends('layouts.storefront')

@section('content')
    <section class="page-intro cart-intro">
        <p class="eyebrow">Your selection</p>
        <h1>Your cart</h1>
        <p>{{ $count }} {{ $count === 1 ? 'item' : 'items' }} ready when you are.</p>
    </section>

    <section class="cart-section">
        @if ($items->isEmpty())
            <div class="empty-cart">
                <h2>Your cart is waiting for its first ride.</h2>
                <a class="storefront-button" href="{{ route('shop') }}">Shop cycling apparel <span aria-hidden="true">&rarr;</span></a>
            </div>
        @else
            <div class="cart-layout">
                <div class="cart-items">
                    @foreach ($items as $item)
                        <article class="cart-item">
                            <div class="cart-item-image" @if ($item['product']->image_url) style="background-image: url('{{ $item['product']->image_url }}')" @endif></div>
                            <div class="cart-item-info">
                                <div>
                                    <p class="eyebrow">{{ $item['product']->category }}</p>
                                    <h2>{{ $item['product']->name }}</h2>
                                    <p>₱{{ number_format((float) $item['product']->price, 2) }} each</p>
                                </div>
                                <div class="cart-item-actions">
                                    <form method="POST" action="{{ route('cart.update', $item['product']) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label for="quantity-{{ $item['product']->id }}">Quantity</label>
                                        <input id="quantity-{{ $item['product']->id }}" name="quantity" type="number" min="0" max="99" value="{{ $item['quantity'] }}">
                                        <button type="submit">Update</button>
                                    </form>
                                    <form method="POST" action="{{ route('cart.remove', $item['product']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-button" type="submit">Remove</button>
                                    </form>
                                </div>
                            </div>
                            <strong class="cart-item-total">₱{{ number_format($item['subtotal'], 2) }}</strong>
                        </article>
                    @endforeach
                </div>
                <aside class="cart-summary">
                    <p class="eyebrow">Order summary</p>
                    <div><span>Subtotal</span><strong>₱{{ number_format($total, 2) }}</strong></div>
                    <div><span>Shipping</span><span>Calculated at checkout</span></div>
                    <hr>
                    @auth
                        <a class="storefront-button" href="{{ route('checkout') }}">Continue to checkout <span aria-hidden="true">&rarr;</span></a>
                    @else
                        <a class="storefront-button" href="{{ route('login') }}">Sign in to checkout <span aria-hidden="true">&rarr;</span></a>
                        <p class="cart-login-note">Your cart will be here when you return.</p>
                    @endauth
                </aside>
            </div>
        @endif
    </section>
@endsection
