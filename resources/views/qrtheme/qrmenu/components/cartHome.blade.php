<div class="home01-cart-sidebar" id="cartSidebar" style="display:none;">
    <div class="home01-cart-page">
        <div class="home01-cart-header" style="justify-content: flex-start;">
            <a href="javascript:void(0);" style="color: #000; margin-right: 20px;">
                <i class="fa-solid fa-chevron-left" id="cartClose"></i>
            </a>
            <h3>Cart</h3>
        </div>
        <div class="home01-cart-items">
            @forelse($items as $item)
                <div class="cart-item">
                    <img src="{{ asset($item->product->image) }}" alt="">
                    <div class="item-text">
                        <h4>{{ $item->product->name }}</h4>
                        <span class="price">Rs{{ $item->price }}</span>
                    </div>
                    <div class="item-action">
                        <span class="remove">
                            <i class="fa fa-xmark close remove-item" data-id="{{ $item->id }}"></i>
                        </span>
                        <div class="home01-qty-box">
                            <button class="count decrease" data-id="{{ $item->id }}">-</button>
                            <span class="countNum">{{ $item->quantity }}</span>
                            <button class="count increase" data-id="{{ $item->id }}">+</button>
                        </div>
                    </div>
                </div>
            @empty
                <p>Your cart is empty.</p>
            @endforelse
        </div>

        <div class="home01-price-box">
            <div class="price-row total">
                <span>Total ({{ $items->sum('quantity') }} items)</span>
                <span>₹ {{ $items->sum(function($i){ return $i->price * $i->quantity; }) }}</span>
            </div>
        </div>

        <div class="home01-checkout-btn">
            <button class="checkout-btn">
                Order Now
            </button>
        </div>
    </div>
</div>