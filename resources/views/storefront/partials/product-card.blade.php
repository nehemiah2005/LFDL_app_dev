<article class="product-card">
    <div class="product-image" @if ($product->image_url) style="background-image: url('{{ $product->image_url }}')" @endif>
        @if ($product->is_featured)
            <span class="product-badge">Featured</span>
        @endif
    </div>
    <div class="product-card-details">
        <div>
            <h3>{{ $product->name }}</h3>
            @if ($product->category)
                <p>{{ $product->category }}</p>
            @endif
        </div>
        <strong>₱{{ number_format((float) $product->price, 2) }}</strong>
    </div>
    <form class="product-cart-form" method="POST" action="{{ route('cart.add', $product) }}">
        @csrf
        <button type="submit">Add to cart <span aria-hidden="true">+</span></button>
    </form>
</article>
