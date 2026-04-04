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

                    <input type="hidden" id="cart_id_hidden" value="{{ $item->cart_id ?? '' }}">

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

                    {{-- ✅ ADDONS SHOW --}}
                        @if(!empty($item->addons))

                            @php
                                $addonsArr = is_string($item->addons) 
                                    ? json_decode($item->addons, true) 
                                    : $item->addons;
                            @endphp

                            @if(!empty($addonsArr) && is_array($addonsArr))

                                @foreach($addonsArr as $addon)

                                    @if($addon['qty'] > 0)

                                        <div class="billorderpay_item" style="padding-left:40px;">

                                            <div class="billorderpay_item_img">

                                                <div style="width:70px;"></div>

                                                <div class="billorderpay_item_text">
                                                    <h4 style="font-size:13px;">
                                                        ➕ {{ $addon['name'] }}
                                                    </h4>

                                                    <span class="pricebill">
                                                        ₹ {{ ($addon['offer_price'] > 0 ? $addon['offer_price'] : $addon['price']) }} 
                                                        X {{ $addon['qty'] }}
                                                    </span>
                                                </div>

                                            </div>

                                            <div class="amountbx">
                                                ₹ {{ number_format((($addon['offer_price'] > 0 ? $addon['offer_price'] : $addon['price']) * $addon['qty']),2) }}
                                            </div>

                                        </div>

                                    @endif

                                @endforeach

                            @endif

                        @endif

                        {{-- *******show addons end************ --}}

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

                // $totalQty = $cartKichen ? $cartKichen->items->sum(function($item){
                //     return !empty($item->variation_id)
                //         ? $item->variation_qty
                //         : $item->item_qty;
                // }) : 0;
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
                <span>Total ({{ $totalQty ?? 0 }} items)</span>
                <span>₹ {{ number_format($total,2) }}</span>
            </div>

        </div>

        <!-- Button -->
        {{-- <div class="home01-checkout-btn">
            <a href="javascript:void(0)" class="checkout-btn generateBillBtn" id="customerInformation" >
                Generate Bill
            </a>
        </div> --}} 

        <div class="home01-checkout-btn">
             @if(!empty($cartKichen->customer_id))
                    {{-- ✅ Customer already hai → direct bill --}}
                    <a href="javascript:void(0)" 
                    class="checkout-btn generateBillBtn">
                        Generate Bill
                    </a>
                @else
                    {{-- ❌ Customer nahi hai → modal open --}}
                    <a href="javascript:void(0)" 
                    class="checkout-btn" 
                    id="customerInformation">
                        Generate Bill
                    </a>
                @endif
        </div>

    </div>
</div>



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

    z-index: 99999999;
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

{{-- *******customer model*************** --}}
<input type="hidden" id="customer_id_hidden" value="">
<div id="customerModal" class="customer-modal">

    <div class="customer-box">

        <!-- ❌ Close -->
        <span class="closeCustomerModal">✖</span>

        <h3>Customer Info</h3>

        <input type="text" id="customerName" placeholder="Enter Name" />
        <input type="number" id="customerMobile" placeholder="Mobile Number" />

        <div class="btns">
            <button class="skipCustomer">Skip</button>
            <button class="submitCustomer">Submit</button>
        </div>

    </div>

</div>
<style>
    /* overlay */
    .customer-modal {
        position: fixed;
        top:0; left:0;
        width:100%; height:100%;
        background: rgba(0,0,0,0.5);
        display:none;
        justify-content:center;
        align-items:center;
        z-index:999999999;
    }

    .customer-modal.active {
        display:flex;
    }

    /* box */
    .customer-box {
        background:#fff;
        padding:20px;
        width:90%;
        max-width:350px;
        border-radius:18px; /* 🔥 more rounded */
        position:relative;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        animation: popupFade 0.3s ease;
    }

    /* heading */
    .customer-box h3 {
        margin-bottom:10px;
        font-size:18px;
        font-weight:600;
    }

    /* inputs */
    .customer-box input {
        width:100%;
        padding:12px;
        margin:8px 0;
        border-radius:10px; /* 🔥 rounded input */
        border:1px solid #ddd;
        font-size:14px;
        outline:none;
        transition: 0.2s;
    }

    /* focus effect */
    .customer-box input:focus {
        border-color:#fc6100;
        box-shadow: 0 0 0 2px rgba(252,97,0,0.15);
    }

    /* buttons wrapper */
    .btns {
        display:flex;
        justify-content:space-between;
        margin-top:15px;
    }

    /* buttons */
    .btns button {
        width:48%;
        padding:12px;
        border:none;
        border-radius:30px; /* 🔥 pill shape */
        font-size:14px;
        cursor:pointer;
        transition:0.3s;
    }

    /* skip button */
    .skipCustomer {
        background:#f1f1f1;
        color:#333;
    }

    /* submit button */
    .submitCustomer {
        background:#fc6100; /* 🔥 main theme color */
        color:#fff;
    }

    /* hover effect */
    .btns button:active {
        transform: scale(0.96);
    }

    /* close button */
    .closeCustomerModal {
        position:absolute;
        right:10px;
        top:10px;
        cursor:pointer;
        background:#f1f1f1;
        width:30px;
        height:30px;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:14px;
    }

    /* animation */
    @keyframes popupFade {
        from {
            transform: translateY(20px) scale(0.95);
            opacity:0;
        }
        to {
            transform: translateY(0) scale(1);
            opacity:1;
        }
    }
</style>