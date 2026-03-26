<div class="orderqr mt-4">
                        <div class="home01-order-card-box">
                            <div class="home01-order-top-box">
                                <span>Order ID : #SPAFD0012</span>
                                <span>Table 01</span>
                            </div>

                            <div class="home01-order-price-box">
                                <div class="total-item">
                                    <p>Total 0 items</p>
                                    <h2>₹ 0.00</h2>
                                </div>

                                <div class="time-box">
                                    <p>25 March 2026 | 08:00 PM</p>
                                    <p style="color: #fff; font-size: 13px;"><b>Status:</b> Pending</p>
                                </div>
                            </div>
                        </div>
                        <div class="orderqr_bottom">
                            {{-- <a href="#" class="orderviewbtn">View Order & Bill</a> --}}
                            <a href="javascript:void(0)" 
   class="orderviewbtn"
   data-table="{{ request('table_id') }}"
   data-tenant="{{ request('tenant_id') }}"
   data-qrmenu="{{ request('qrmenu') }}">
   View Order & Bill
</a>
                        </div>
                    </div>
 <div id="cartContainer"></div>