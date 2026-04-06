@extends('qrtheme.' . request()->tenant->qr_theme . '.layouts.app')
 {{-- @include('qrtheme.' . request()->tenant->qr_theme . '.layouts.searchbar') --}}

<div class="home01-section">
    <div class="">
        <div class="home01-wrapper mobile">

            <div class="overlay" id="overlay"></div>
            <div class="home01-content-box boxpaddingbottm">
                <!-- HEADER -->
                <div class="home01-header-box" style="margin-bottom: 10px;">
                    <div class="home01-title-info">
                      
                    
                        <div class="welcome-text-box">

                         
                             <p style="  "> 
                                    <div id="cartContainer"></div>
                                <p class="table-info" style="    background: #000;
                                    color: #fff;
                                    text-align: center;
                                    padding: 1px 0;
                                    border-radius: 35px;
                                    font-size: 12px;
                                    max-width: 147px;
                                    //margin: 5px auto;
                                ">
                                Welcome! | <strong> {{ $tableNo }}</strong>
                            </p>
                                <span style="  font-size: 22px; color: #000000; margin-bottom: 5px;
                                font-weight: bold;">{{ request()->tenant->name }}</span>
                                  
                             </p>

                           

                        </div>
                         
                        
                    </div>

                    <div id="liveNotification">
                        {{-- <span class="closeBtn">✖</span> --}}
                        <h4 id="notifTitle"></h4>
                        <p id="notifBody"></p>
                    </div>
                   
                    <a href="javascript:void(0);" class="home01-cart-box" data-table="{{ request('table_id') }}"
                        data-tenant="{{ request('tenant_id') }}" data-qrmenu="{{ request('qrmenu') }}">
                        <svg width="20" height="22" viewBox="0 0 20 22" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M4 1L1 5V19C1 19.5304 1.21071 20.0391 1.58579 20.4142C1.96086 20.7893 2.46957 21 3 21H17C17.5304 21 18.0391 20.7893 18.4142 20.4142C18.7893 20.0391 19 19.5304 19 19V5L16 1H4Z"
                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M1 5H19" stroke="white" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M14 9C14 10.0609 13.5786 11.0783 12.8284 11.8284C12.0783 12.5786 11.0609 13 10 13C8.93913 13 7.92172 12.5786 7.17157 11.8284C6.42143 11.0783 6 10.0609 6 9"
                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        {{-- <span>2</span> --}}
                        <span id="cartQtyBadge" style="display:none;"></span>
                    </a>

                    <div id="cartToast" class="cart-toast">
                        <span id="cartToastMsg">Item added to cart</span>
                        {{-- <button onclick="closeCartToast()">✖</button> --}}
                    </div>



                </div>
                

                @include('qrtheme.' . request()->tenant->qr_theme . '.components.homebanner')
                <div style="justify-content: center; display: flex; ">
                <?php $vegNonVeg='Veg'; ?>
                @include('qrtheme.' . request()->tenant->qr_theme . '.components.vegNonVeg', [
                            'vegNonVeg' => $vegNonVeg,
                        ])
                </div>
               

                @include('qrtheme.' . request()->tenant->qr_theme . '.partials.items', ['data' => $data])

                
                <div id="sendCardWrapper"></div>
                <div id="billContainer"></div>

            </div>
        </div>
    </div>
</div>
<!-- ++++++++++++ home01 section end +++++++++++++ -->

@include('qrtheme.' . request()->tenant->qr_theme . '.components.itemVariant')
@include('qrtheme.' . request()->tenant->qr_theme . '.components.reviewTitle')





<style>
    .food-card {
        display: flex;
        flex-direction: column;
    }

    /* .food-img {
        flex-shrink: 0;
    } */

    .food-content-box {
        flex-grow: 1;
    }
</style>
<div id="loadingScreen"
    style="
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    z-index:9999;
">