<div class="foodDetail-section bill-sidebar" id="billSection">
    <div class="foodDetail-Wrapper">

        <!-- Header -->
        <div class="foodDetail-header">
            <a href="javascript:void(0);" class="billCloseBtn">
                <i class="fa-solid fa-chevron-left arrowIcon"></i>
            </a>
            <h3>Your Bill</h3>
            <div class="filter-icon" style="width: 40px;"></div>
        </div>

        <!-- Items -->
        <div class="billorderpay">

            @if(!empty($cartKichen) && $cartKichen->items && $cartKichen->items->count())

                @foreach($cartKichen->items as $item)

                    @php
                        $imageSrc = $item->item && $item->item->image
                            ? asset('items/'.$item->item->image)
                            : asset('adminAssests/imgfood/food-1.png');

                        $qty = !empty($item->variation_id)
                            ? ($item->variation_qty ?? 0)
                            : ($item->item_qty ?? 0);

                       $item_price = !empty($item->variation_id)
                                    ? (
                                        (!empty($item->variation_offer_price) && $item->variation_offer_price > 0)
                                            ? $item->variation_offer_price
                                            : $item->variation_price
                                    )
                                    : (
                                        (!empty($item->item_offer_price) && $item->item_offer_price > 0)
                                            ? $item->item_offer_price
                                            : $item->item_price
                                    );
                    @endphp

                    <div class="billorderpay_item">
                        <div class="billorderpay_item_img">

                            <img  style=" max-width: 70px;" src="{{ $imageSrc }}">

                            <div class="billorderpay_item_text">
                                <h4>
                                    {{ $item->item_name }}
                                    @if(!empty($item->variation_name))
                                        ({{ $item->variation_name }})
                                    @endif
                                </h4>

                                <span class="pricebill">
                                    ₹ {{ number_format($item_price ?? 0,2) }} 
                                    X <span class="countNum">{{ $qty }}</span>
                                </span>
                            </div>

                        </div>

                        <div class="amountbx">
                            ₹ {{ number_format($item->total ?? 0, 2) }}
                        </div>
                    </div>

                @endforeach

            @else
                <p style="text-align:center;">No items in bill</p>
            @endif

        </div>

        <!-- Promo -->
        {{-- <div class="home01-promo-box">
            <input class="promocode" type="text" placeholder="Promo Code">
            <button id="openOfferBtn">Apply</button>
        </div> --}}

        {{-- <div class="home01-view-promo">
            <a class="promooffer" id="openFilterBtn">View Promo Code</a>
        </div> --}}

        <!-- Price -->
        <div class="home01-price-box">

            @php
                $subtotal = $cartKichen ? $cartKichen->items->sum('total') : 0;
                $shipping = 0;
                $discount = 0;
                $total = $subtotal + $shipping - $discount;

                $totalQty = $cartKichen ? $cartKichen->items->sum(function($item){
                    return !empty($item->variation_id)
                        ? $item->variation_qty
                        : $item->item_qty;
                }) : 0;
            @endphp

            <div class="price-row">
                <span>Subtotal</span>
                <span>₹ {{ number_format($subtotal,2) }}</span>
            </div>

            <div class="price-row">
                <span>Shipping</span>
                <span>₹ {{ number_format($shipping,2) }}</span>
            </div>

            <div class="price-row">
                <span>Promo Discount</span>
                <span>₹ {{ number_format($discount,2) }}</span>
            </div>

            <div class="price-row total">
                <span>Total ({{ $totalQty }} items)</span>
                <span>₹ {{ number_format($total,2) }}</span>
            </div>

        </div>

        <!-- Button -->
        <div class="home01-checkout-btn">
            <a href="javascript:void(0)" class="checkout-btn">
                Generate Bill
            </a>
        </div>

    </div>
</div>

<!-- Promo Popup -->
{{-- <div class="filter-popoup-section">
    <div class="filter-overlay">
        <div class="filter-box">
            <div class="filter-header">
                <h3>Promo Code</h3>
                <span class="filterClose-btn" id="closeFilterBtn">✕</span>
            </div>
            <hr>

            <div class="promo-card-main-box">

                <div class="promo-card">
                    <div class="promo-left">
                        <h4>WELCOME50</h4>
                        <p>Get 50% OFF on your first order</p>
                        <span>Min order ₹20</span>
                    </div>
                    <button class="apply-btn">Apply</button>
                </div>

                <div class="promo-card">
                    <div class="promo-left">
                        <h4>FOOD20</h4>
                        <p>Flat 20% OFF on all food items</p>
                        <span>Min order ₹15</span>
                    </div>
                    <button class="apply-btn">Apply</button>
                </div>

                <div class="promo-card">
                    <div class="promo-left">
                        <h4>FREEDEL</h4>
                        <p>Free delivery on orders above ₹25</p>
                        <span>Valid today only</span>
                    </div>
                    <button class="apply-btn">Apply</button>
                </div>

            </div>
        </div>
    </div>
</div> --}}

<style>
#billSection {
    position: fixed;
    top: 0;
    right: -100%;
    width: 100%;
    height: 100%;
    background: #fff;
    z-index: 9999;
    transition: 0.4s ease;
}

#billSection.active {
    right: 0;
}
</style>