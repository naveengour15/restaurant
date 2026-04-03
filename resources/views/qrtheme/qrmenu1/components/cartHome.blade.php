<div class="home01-cart-sidebar cart-page" id="cartSidebar">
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
                    
                        // $imageSrc = $item->item && $item->item->image
                        //     ? asset('items/'.$item->item->image)
                        //     : asset('adminAssests/imgfood/food-1.png');

                       $image = (!empty($item->item) && !empty($item->item->image))
                        ? Storage::disk('s3')->url($item->item->image)
                        : asset('adminAssests/imgfood/food-1.png');
                    @endphp

                    <div class="cart-item" data-id="{{ $item->id }}">
                        <img src="{{$image}}" alt="{{ $item->item_name }}">

                        {{-- <img src="{{ Storage::disk('s3')->url($item->item->image) }}" alt="{{ $item->item_name }}"> --}}

                        <div class="item-text">
                            <h4>
                                {{ $item->item_name }}
                                
                                @if(!empty($item->variation_name))
                                    ({{ $item->variation_name }})
                                @endif
                            </h4>

                            @php
                                if(!empty($item->variation_id)){

                                        $price = (!empty($item->variation_offer_price) && $item->variation_offer_price > 0)
                                            ? $item->variation_offer_price
                                            : $item->variation_price;

                                        $qty = $item->variation_qty;
                                    } else {
                                    $price = !empty($item->item_offer_price) 
                                        ? $item->item_offer_price 
                                        : $item->item_price;

                                    
                                }

                                $itemtotal = $price ;
                            @endphp

                           
                            <span class="price">
                                ₹ <span class="itemTotal">{{ number_format($itemtotal, 2, '.', '') }}</span>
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

                    {{-- ✅ ADDONS SHOW --}}
                       
                        @if(!empty($item->addons))

                            @php
                                $addonsArr = is_string($item->addons) 
                                    ? json_decode($item->addons, true) 
                                    : $item->addons;
                            @endphp

                            @if(!empty($addonsArr) && is_array($addonsArr))

                                {{-- 🔹 Addons Label --}}
                                <div style="padding-left:60px; font-size:12px; color:#777; margin-top:5px;">
                                    Addons
                                </div>

                                @foreach($addonsArr as $addon)

                                    @if($addon['qty'] > 0)

                                        <div class="cart-item addon-item addon-row" style="padding-left:50px;">

                                            {{-- ❌ image removed (space maintained) --}}
                                            <div style="width:40px;"></div>

                                            <div class="item-text">
                                                <h4 style="font-size:13px; margin:0;">
                                                    ➕ {{ $addon['name'] }}
                                                </h4>

                                                <span class="price">
                                                    ₹ {{ $addon['offer_price'] > 0 ? $addon['offer_price'] : $addon['price'] }}
                                                </span>
                                            </div>

                                            <div class="item-action">

                                                <div class="home01-qty-box">

                                                    {{-- ➖ Decrease --}}
                                                    <button class="count addon-decrease-cart"
                                                        data-id="{{ $addon['id'] }}"
                                                        data-item="{{ $item->item_id }}"
                                                        data-variant="{{ $item->variation_id }}"
                                                        @if($addon['qty'] <= 1) disabled @endif
                                                    >
                                                        -
                                                    </button>

                                                    <span class="countNum" id="addon-qty-cart-{{ $item->variation_id }}-{{ $addon['id'] }}">
                                                        {{ $addon['qty'] }}
                                                    </span>

                                                    {{-- ➕ Increase --}}
                                                    <button class="count addon-increase-cart"
                                                        data-id="{{ $addon['id'] }}"
                                                        data-item="{{ $item->item_id }}"
                                                        data-variant="{{ $item->variation_id }}"
                                                        data-name="{{ $addon['name'] }}"
                                                        data-price="{{ $addon['price'] }}"
                                                         data-offer="{{ $addon['offer_price'] }}"
                                                    >
                                                        +
                                                    </button>

                                                    {{-- ❌ Delete --}}
                                                    <span class="remove-addon-cart" style="cursor:pointer; margin-left:8px;"
                                                        data-id="{{ $addon['id'] }}"
                                                        data-item="{{ $item->item_id }}"
                                                        data-variant="{{ $item->variation_id }}">
                                                        <i class="fa fa-xmark"></i>
                                                    </span>

                                                </div>

                                            </div>

                                        </div>

                                    @endif

                                @endforeach

                            @endif

                        @endif
                          {{-- ✅ ADDONS SHOW end --}}

                @endforeach

            @else
                <p style="text-align:center;">Cart Empty</p>
            @endif

        </div>

        <div class="home01-price-box">

            @if ($cartQty>=1)
                <div class="price-row total">
                    <span id="cartTotalQty">
                         Total ({{ $cartQty ?? 0 }} items)
                    </span>
                    <span id="cartTotalPrice">
                        ₹ {{ number_format($cartTotal ?? 0, 2, '.', '') }}
                    </span>
                </div>
            @endif

        </div>
  
       <div class="home01-checkout-btn">
        @if ($cartQty>=1)
            <button class="checkout-btn sendToKitchen">Order Now</button>
        @endif
        </div>
        
    </div>
</div>