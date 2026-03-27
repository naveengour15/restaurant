<div class="home01-cart-sidebar" id="cartSidebar">
    <div class="home01-cart-page">

        <div class="home01-cart-header" style="justify-content:flex-start;">
            <a href="javascript:void(0);" style="color:#000;margin-right:20px;">
                <i class="fa-solid fa-chevron-left" id="cartClose"></i>
            </a>
            <h3>Cart</h3>
        </div>

        <div class="home01-cart-items" id="cartItems">

            @if ($cart && $cart->items->count())

                @foreach ($cart->items as $item)
                    @php
                        $imageSrc = $item->item && $item->item->image
                            ? asset('items/'.$item->item->image)
                            : asset('adminAssests/imgfood/food-1.png');
                    @endphp

                    <div class="cart-item" data-id="{{ $item->id }}">
                        <img src="{{ $imageSrc }}" alt="{{ $item->item_name }}">

                        <div class="item-text">
                            <h4>
                                {{ $item->item_name }}
                                
                                @if(!empty($item->variation_name))
                                    ({{ $item->variation_name }})
                                @endif
                            </h4>
                            <span class="price">
                                ₹ <span class="itemTotal">{{ number_format($item->total, 2, '.', '') }}</span>
                            </span>
                        </div>

                        <div class="item-action">
                            <span class="remove">
                                <i class="fa fa-xmark close remove-item"  data-id="{{ $item->id }}"></i>
                            </span>

                            @php
                                $qty = !empty($item->variation_id) 
                                    ? ($item->variation_qty ?? 0) 
                                    : ($item->item_qty ?? 0);
                            @endphp

                            <div class="home01-qty-box">

                                <button class="count decrease"
                                    data-id="{{ $item->item_id }}"
                                    data-variant-id="{{ $item->variation_id }}"
                                    @if($qty <= 1) disabled @endif
                                >-</button>

                                <span class="countNum">{{ $qty }}</span>

                                <button class="count increase"
                                    data-id="{{ $item->item_id }}"
                                    data-variant-id="{{ $item->variation_id }}"
                                >+</button>

                            </div>
                        </div>
                    </div>

                @endforeach

            @else
                <p style="text-align:center;">Cart Empty</p>
            @endif

        </div>

        <div class="home01-price-box">

            @if ($cart)
                <div class="price-row total">
                    <span id="cartTotalQty">
                        Total ({{ $cart->items->sum('variation_qty') }} items)
                    </span>
                    <span id="cartTotalPrice">
                        ₹ {{ number_format($cart->items->sum('total'), 2, '.', '') }}
                    </span>
                </div>
            @endif

        </div>

       <div class="home01-checkout-btn">
            <button class="checkout-btn sendToKitchen">Order Now</button>
        </div>
    </div>
</div>