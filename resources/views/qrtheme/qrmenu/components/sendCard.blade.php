<div class="orderqr mt-4">

    <div class="home01-order-card-box">

        <div class="home01-order-top-box">
            <span>Order ID : #{{ $cart->id ?? '----' }}</span>
            <span>{{ $cart->table_no ?? 'Table --' }}</span>
        </div>

        <div class="home01-order-price-box">
            <div class="total-item">
                {{-- <p>Total {{ $cart ? $cart->items->count() : 0 }} items</p> --}}
                <p>Total {{ $cartQty ?? 0 }} items</p>
                <h2>₹ {{ $cart ? number_format($cart->items->sum('total'),2) : '0.00' }}</h2>
            </div>

            <div class="time-box">
                <p>{{ now()->format('d M Y | h:i A') }}</p>
                <p style="color:#fff;font-size:13px;">
                    <b>Status:</b> 
                        {{ ($cart && $cart->items && $cart->items->count()) 
                            ? optional($cart->items->last())->status 
                            : '----' 
                        }}
                </p>
            </div>
        </div>

    </div>

    <div class="orderqr_bottom">
        <a href="javascript:void(0)" 
            class="orderviewbtn"
            data-table="{{ request('table_id') }}"
            data-tenant="{{ request('tenant_id') }}"
            data-qrmenu="{{ request('qrmenu') }}">
            View Order & Bill
        </a>
    </div>

</div>