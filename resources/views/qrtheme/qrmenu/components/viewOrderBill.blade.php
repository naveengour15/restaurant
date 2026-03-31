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
                        // $imageSrc = $item->item && $item->item->image
                        //     ? asset('items/'.$item->item->image)
                        //     : asset('adminAssests/imgfood/food-1.png');

                              $billImage = (!empty($item->item) && !empty($item->item->image))
                                ? Storage::disk('s3')->url($item->item->image)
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

                            {{-- <img  style=" max-width: 70px;" src="{{ $imageSrc }}"> --}}
                            <img  style=" max-width: 70px;" src="{{ $billImage }}" alt="{{ $item->item_name }}">
                            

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

            {{-- <div class="price-row">
                <span>Shipping</span>
                <span>₹ {{ number_format($shipping,2) }}</span>
            </div> --}}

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
            <a href="javascript:void(0)" class="checkout-btn" id="generateBillBtn">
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
    /* ================= SIDEBAR ================= */

#billSection {
    position: fixed;
    top: 0;
    right: -100%;
    width: 100%;
    max-width: 420px;
    height: 100%;
       background: var(--bodybg);
    z-index: 999999;
    transition: right 0.35s ease-in-out;
    box-shadow: -5px 0 25px rgba(0,0,0,0.15);
    overflow-y: auto;
    padding-bottom: 25px;
}

#billSection.active {
    right: 0;
}

/* ================= SIDEBAR OVERLAY ================= */

.sidebar-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    opacity: 0;
    visibility: hidden;
    transition: 0.3s ease;
    z-index: 9998;
}

.sidebar-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* ================= MODAL OVERLAY ================= */

.bill-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    display: flex;
    justify-content: center;
    align-items: center;

    opacity: 0;
    visibility: hidden;
    transition: 0.3s ease;

    z-index: 100000;
}

.bill-modal-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* ================= MODAL BOX ================= */

.bill-modal-box {
    width: 95%;
    max-width: 450px;
    background: #fff;
    border-radius: 12px;
    padding: 18px;
    max-height: 90vh;
    overflow-y: auto;

    transform: scale(0.9);
    transition: 0.3s ease;

    font-family: Arial, sans-serif;
}

.bill-modal-overlay.active .bill-modal-box {
    transform: scale(1);
}

/* ================= CLOSE BUTTON ================= */

.bill-modal-close {
    position: absolute;
    right: 12px;
    top: 10px;
    cursor: pointer;
    background: #eee;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ================= INVOICE HEADER ================= */

.invoice-header {
    text-align: center;
    border-bottom: 1px dashed #ccc;
    padding-bottom: 10px;
    margin-bottom: 12px;
}

.invoice-header h2 {
    margin: 0;
    font-size: 18px;
}

.invoice-header p {
    font-size: 12px;
    color: #666;
}

/* ================= INVOICE ITEMS ================= */

.invoice-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
    font-size: 14px;
}

.invoice-item-name {
    max-width: 65%;
}

/* ================= SUMMARY ================= */

.invoice-summary {
    border-top: 1px dashed #ccc;
    margin-top: 12px;
    padding-top: 10px;
}

.invoice-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 6px;
    font-size: 14px;
}

.invoice-total {
    font-weight: bold;
    font-size: 16px;
    border-top: 1px dashed #ccc;
    padding-top: 8px;
}

/* ================= OPTIONAL ANIMATION (NOT REQUIRED) ================= */

@keyframes slideUp {
    from {
        transform: translateY(30px) scale(0.95);
        opacity: 0;
    }
    to {
        transform: translateY(0) scale(1);
        opacity: 1;
    }
}
</style>

<div class="bill-modal-overlay" id="billModal">
    <div class="bill-modal-box">

        <span class="bill-modal-close" id="closeBillModal">✕</span>

        <div id="billModalContent"></div>

    </div>
</div>