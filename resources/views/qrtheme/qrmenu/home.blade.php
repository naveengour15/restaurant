@extends('qrtheme.'.request()->tenant->qr_theme.'.layouts.app')
    <!-- ++++++++++++ home01 section start +++++++++++++ -->
    <div class="home01-section">
        <div class="">
            <div class="home01-wrapper mobile">
                <!-- <div class="sidebar" id="sidebar">
                    <div class="side-header">Menu
                        <i class="fa fa-xmark close" id="closeBtn"></i>
                    </div>
                    <ul>
                        <li><i class="fa fa-home"></i> Home</li>
                        <li><i class="fa fa-utensils"></i> Restaurants</li>
                        <li><i class="fa fa-heart"></i> Favorites</li>
                        <li><i class="fa fa-user"></i> Profile</li>
                        <li><i class="fa fa-gear"></i> Settings</li>
                    </ul>
                </div> -->
                <div class="overlay" id="overlay"></div>
                <div class="home01-content-box boxpaddingbottm">
                    <!-- HEADER -->
                    <div class="home01-header-box">
                        <div class="home01-title-info">
                            <div class="menu-icon">
                                <a href="#" id="menuBtn">
                                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 13L11 13" stroke="#181C2E" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M1 7L17 7" stroke="#181C2E" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M1 1L7 1" stroke="#181C2E" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>

                                </a>
                            </div>
                            <div class="welcome-text-box">
                                <p>Welcome</p>
                                <h3>To, chaloonline</h3>
                            </div>
                        </div>
                        <a href="#" class="home01-cart-box">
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

                            <span>2</span>
                        </a>
                    </div>

                    <div class="home01-search-box">
                        <h2>Hey Septa, <span> Good Afternoon!</span></h2>
                        <div class="search">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M11.5 21C16.7467 21 21 16.7467 21 11.5C21 6.25329 16.7467 2 11.5 2C6.25329 2 2 6.25329 2 11.5C2 16.7467 6.25329 21 11.5 21Z"
                                    stroke="#403F3E" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M22 22L20 20" stroke="#403F3E" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>

                            <input placeholder="What will you like to eat?">
                        </div>
                    </div>
                    <div class="orderqr">
                    <div class="home01-order-card-box">
                        <div class="home01-order-top-box">
                            <span>Order ID : #SPAFD0012</span>
                            <span>Table 01</span>
                        </div>

                        <div class="home01-order-price-box">
                            <div class="total-item">
                                <p>Total 7 items</p>
                                <h2>₹ 2000.00</h2>
                            </div>

                            <div class="time-box">
                                <p>15 Nov 2025 | 08:00 PM</p>
                                <p style="color: #fff; font-size: 13px;"><b>Status:</b> Preparing</p>
                            </div>
                        </div>
                    </div>
                    <div class="orderqr_bottom">
                    <a href="vieworder.html" class="orderviewbtn">View Order & Bill</a>
                </div>
            </div>

                    <div class="section-title-box">
                        <h4>All Categories</h4>
                       <a href="{{ route('categories') }}"> See All</a>
                            <svg width="7" height="12" viewBox="0 0 7 12" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 11L6 6L1 1" stroke="#A0A5BA" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>

                    <div class="home01-categories-box">
                        <div class="categoryBox active">
                            <div class="category-img">
                                {{-- <img src="images/category-img-01.png" alt=""> --}}
                                <img src="{{ asset('qrmenu/images/category-img-01.png') }}" alt="">
                            </div>
                            <p>All</p>
                        </div>

                        <div class="categoryBox">
                            <div class="category-img">
                                {{-- <img src="images/category-img-02.png" alt=""> --}}
                                <img src="{{ asset('qrmenu/images/category-img-02.png') }}" alt="">
                            </div>
                            <p>Pizza</p>
                        </div>

                        <div class="categoryBox">
                            <div class="category-img">
                                {{-- <img src="images/category-img-03.png" alt=""> --}}
                                <img src="{{ asset('qrmenu/images/category-img-03.png') }}" alt="">
                            </div>
                            <p>Burger</p>
                        </div>

                    </div>

                    <!-- RESTAURANTS -->
                    <div class="section-title-box">
                        <h4>Open Restaurants</h4>
                        <a href="allitems.html">See All
                            <svg width="7" height="12" viewBox="0 0 7 12" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 11L6 6L1 1" stroke="#A0A5BA" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>

                    <div class="food-card-box">
                        <div class="swiper food-card-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="food-card">
                                        <div class="food-img">
                                            {{-- <img src="images/food-img-01.png"> --}}
                                            <img src="{{ asset('qrmenu/images/food-img-01.png') }}" alt="">
                                        </div>
                                        <div class="food-content-box">
                                            <h3>Frittata Spinach</h3>
                                           <!-- <p>Savory, fluffy, nutritious delight.</p> -->
                                  
                                            <h4 class="pricebx">₹ 120.00</h4>
                                            <div class="food-bottom-box">
                                                <div class="food-info">
                                                    <span class="rating"> 4
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    <span class="time">⏱ 30min</span>
                                                </div>

                                                <div class="add-section">
                                                    <button class="add-btn">+</button>
                                                    <div class="counter">
                                                        <button class="minus">-</button>
                                                        <span class="count">1</span>
                                                        <button class="plus">+</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="food-card">
                                        <div class="food-img">
                                            {{-- <img src="images/food-img-01.png"> --}}
                                            <img src="{{ asset('qrmenu/images/food-img-01.png') }}" alt="">
                                        </div>
                                        <div class="food-content-box">
                                            <h3>Frittata Spinach</h3>
                                             <!-- <p>Savory, fluffy, nutritious delight.</p> -->
                                            <h4 class="pricebx">₹ 120.00</h4>
                                            <div class="food-bottom-box">
                                                <div class="food-info">
                                                    <span class="rating"> 4
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    <span class="time">⏱ 30min</span>
                                                </div>

                                                <div class="add-section">
                                                    <button class="add-btn">+</button>
                                                    <div class="counter">
                                                        <button class="minus">-</button>
                                                        <span class="count">1</span>
                                                        <button class="plus">+</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="food-card">
                                        <div class="food-img">
                                            {{-- <img src="images/food-img-01.png"> --}}
                                            <img src="{{ asset('qrmenu/images/food-img-01.png') }}" alt="">
                                        </div>
                                        <div class="food-content-box">
                                            <h3>Frittata Spinach</h3>
                                             <!-- <p>Savory, fluffy, nutritious delight.</p> -->
                                            <h4 class="pricebx">₹ 120.00</h4>
                                            <div class="food-bottom-box">
                                                <div class="food-info">
                                                    <span class="rating"> 4
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    <span class="time">⏱ 30min</span>
                                                </div>

                                                <div class="add-section">
                                                    <button class="add-btn">+</button>
                                                    <div class="counter">
                                                        <button class="minus">-</button>
                                                        <span class="count">1</span>
                                                        <button class="plus">+</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="food-card">
                                        <div class="food-img">
                                            {{-- <img src="images/food-img-01.png"> --}}
                                            <img src="{{ asset('qrmenu/images/food-img-01.png') }}" alt="">
                                        </div>
                                        <div class="food-content-box">
                                            <h3>Frittata Spinach</h3>
                                             <!-- <p>Savory, fluffy, nutritious delight.</p> -->
                                            <h4 class="pricebx">₹ 120.00</h4>
                                            <div class="food-bottom-box">
                                                <div class="food-info">
                                                    <span class="rating"> 4
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    <span class="time">⏱ 30min</span>
                                                </div>

                                                <div class="add-section">
                                                    <button class="add-btn">+</button>
                                                    <div class="counter">
                                                        <button class="minus">-</button>
                                                        <span class="count">1</span>
                                                        <button class="plus">+</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="section-title-box">
                        <h4>Open Restaurants</h4>
                        <a href="allitems.html">See All
                            <svg width="7" height="12" viewBox="0 0 7 12" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 11L6 6L1 1" stroke="#A0A5BA" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>

                    <div class="food-card-box">
                        <div class="swiper food-card-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="food-card">
                                        <div class="food-img">
                                            {{-- <img src="images/food-img-01.png"> --}}
                                            <img src="{{ asset('qrmenu/images/food-img-01.png') }}" alt="">
                                        </div>
                                        <div class="food-content-box">
                                            <h3>Frittata Spinach</h3>
                                             <!-- <p>Savory, fluffy, nutritious delight.</p> -->
                                            <h4 class="pricebx">₹ 120.00</h4>
                                            <div class="food-bottom-box">
                                                <div class="food-info">
                                                    <span class="rating"> 4
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    <span class="time">⏱ 30min</span>
                                                </div>

                                                <div class="add-section">
                                                    <button class="add-btn">+</button>
                                                    <div class="counter">
                                                        <button class="minus">-</button>
                                                        <span class="count">1</span>
                                                        <button class="plus">+</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="food-card">
                                        <div class="food-img">
                                            {{-- <img src="images/food-img-01.png"> --}}
                                            <img src="{{ asset('qrmenu/images/food-img-01.png') }}" alt="">
                                        </div>
                                        <div class="food-content-box">
                                            <h3>Frittata Spinach</h3>
                                             <!-- <p>Savory, fluffy, nutritious delight.</p> -->
                                            <h4 class="pricebx">₹ 120.00</h4>
                                            <div class="food-bottom-box">
                                                <div class="food-info">
                                                    <span class="rating"> 4
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    <span class="time">⏱ 30min</span>
                                                </div>

                                                <div class="add-section">
                                                    <button class="add-btn">+</button>
                                                    <div class="counter">
                                                        <button class="minus">-</button>
                                                        <span class="count">1</span>
                                                        <button class="plus">+</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="food-card">
                                        <div class="food-img">
                                            {{-- <img src="images/food-img-01.png"> --}}
                                            <img src="{{ asset('qrmenu/images/food-img-01.png') }}" alt="">
                                        </div>
                                        <div class="food-content-box">
                                            <h3>Frittata Spinach</h3>
                                             <!-- <p>Savory, fluffy, nutritious delight.</p> -->
                                            <h4 class="pricebx">₹ 120.00</h4>
                                            <div class="food-bottom-box">
                                                <div class="food-info">
                                                    <span class="rating"> 4
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    <span class="time">⏱ 30min</span>
                                                </div>

                                                <div class="add-section">
                                                    <button class="add-btn">+</button>
                                                    <div class="counter">
                                                        <button class="minus">-</button>
                                                        <span class="count">1</span>
                                                        <button class="plus">+</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="food-card">
                                        <div class="food-img">
                                            {{-- <img src="images/food-img-01.png"> --}}
                                            <img src="{{ asset('qrmenu/images/food-img-01.png') }}" alt="">
                                        </div>
                                        <div class="food-content-box">
                                            <h3>Frittata Spinach</h3>
                                             <!-- <p>Savory, fluffy, nutritious delight.</p> -->
                                            <h4 class="pricebx">₹ 120.00</h4>
                                            <div class="food-bottom-box">
                                                <div class="food-info">
                                                    <span class="rating"> 4
                                                        <i class="fa-solid fa-star"></i>
                                                    </span>
                                                    <span class="time">⏱ 30min</span>
                                                </div>

                                                <div class="add-section">
                                                    <button class="add-btn">+</button>
                                                    <div class="counter">
                                                        <button class="minus">-</button>
                                                        <span class="count">1</span>
                                                        <button class="plus">+</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- SUGGESTED -->
                    <div class="section-title-box">
                        <h4>Suggested Food</h4>
                    </div>

                    <div class="suggest-food-section">
                        <div class="suggest-food-item">
                            <div class="item-img">
                                {{-- <img src="images/suggest-img-01.png"> --}}
                                <img src="{{ asset('qrmenu/images/suggest-img-01.png') }}" alt="">
                            </div>
                            <div class="item-text">
                                <h5>Pizza</h5>
                                <p>
                                    <svg width="16" height="15" viewBox="0 0 16 15" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M7.52499 1.13861C7.58459 0.953795 7.84607 0.953795 7.90568 1.13861L9.34571 5.60377C9.37241 5.68654 9.44953 5.74257 9.5365 5.74238L14.2281 5.73213C14.4223 5.7317 14.5031 5.98039 14.3458 6.09419L10.5441 8.84355C10.4737 8.89452 10.4442 8.98518 10.4713 9.06783L11.9308 13.5267C11.9912 13.7112 11.7797 13.8649 11.6228 13.7504L7.83324 10.9845C7.763 10.9332 7.66767 10.9332 7.59742 10.9845L3.80785 13.7504C3.651 13.8649 3.43945 13.7112 3.49987 13.5267L4.95941 9.06783C4.98646 8.98518 4.95701 8.89452 4.88654 8.84355L1.08491 6.09419C0.927559 5.98039 1.00836 5.7317 1.20255 5.73213L5.89417 5.74238C5.98113 5.74257 6.05826 5.68654 6.08495 5.60377L7.52499 1.13861Z"
                                            stroke="#FF7622" stroke-width="2" />
                                    </svg>
                                    4.7
                                </p>
                            </div>
                        </div>

                        <div class="suggest-food-item">
                            <div class="item-img">
                                {{-- <img src="images/suggest-img-02.png"> --}}
                                <img src="{{ asset('qrmenu/images/suggest-img-02.png') }}" alt="">
                            </div>
                            <div class="item-text">
                                <h5>Burger</h5>
                                <p>
                                    <svg width="16" height="15" viewBox="0 0 16 15" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M7.52499 1.13861C7.58459 0.953795 7.84607 0.953795 7.90568 1.13861L9.34571 5.60377C9.37241 5.68654 9.44953 5.74257 9.5365 5.74238L14.2281 5.73213C14.4223 5.7317 14.5031 5.98039 14.3458 6.09419L10.5441 8.84355C10.4737 8.89452 10.4442 8.98518 10.4713 9.06783L11.9308 13.5267C11.9912 13.7112 11.7797 13.8649 11.6228 13.7504L7.83324 10.9845C7.763 10.9332 7.66767 10.9332 7.59742 10.9845L3.80785 13.7504C3.651 13.8649 3.43945 13.7112 3.49987 13.5267L4.95941 9.06783C4.98646 8.98518 4.95701 8.89452 4.88654 8.84355L1.08491 6.09419C0.927559 5.98039 1.00836 5.7317 1.20255 5.73213L5.89417 5.74238C5.98113 5.74257 6.05826 5.68654 6.08495 5.60377L7.52499 1.13861Z"
                                            stroke="#FF7622" stroke-width="2" />
                                    </svg>
                                    4.3
                                </p>
                            </div>
                        </div>

                        <div class="suggest-food-item">
                            <div class="item-img">
                                {{-- <img src="images/suggest-img-03.png"> --}}
                                <img src="{{ asset('qrmenu/images/suggest-img-03.png') }}" alt="">
                            </div>
                            <div class="item-text">
                                <h5>Coffee</h5>
                                <p>
                                    <svg width="16" height="15" viewBox="0 0 16 15" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M7.52499 1.13861C7.58459 0.953795 7.84607 0.953795 7.90568 1.13861L9.34571 5.60377C9.37241 5.68654 9.44953 5.74257 9.5365 5.74238L14.2281 5.73213C14.4223 5.7317 14.5031 5.98039 14.3458 6.09419L10.5441 8.84355C10.4737 8.89452 10.4442 8.98518 10.4713 9.06783L11.9308 13.5267C11.9912 13.7112 11.7797 13.8649 11.6228 13.7504L7.83324 10.9845C7.763 10.9332 7.66767 10.9332 7.59742 10.9845L3.80785 13.7504C3.651 13.8649 3.43945 13.7112 3.49987 13.5267L4.95941 9.06783C4.98646 8.98518 4.95701 8.89452 4.88654 8.84355L1.08491 6.09419C0.927559 5.98039 1.00836 5.7317 1.20255 5.73213L5.89417 5.74238C5.98113 5.74257 6.05826 5.68654 6.08495 5.60377L7.52499 1.13861Z"
                                            stroke="#FF7622" stroke-width="2" />
                                    </svg>
                                    4.0
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="bottomnavboxbox_one">
                        <div class="bottom-nav-box">
                            <ul>
                                <li>
                                    <a href="javascript:;">
                                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <line x1="0.905" y1="26.9975" x2="26.095" y2="26.9975" stroke="white"
                                                stroke-width="1.81" stroke-linecap="round" />
                                            <path
                                                d="M22.6748 7.9255V18.5705C22.6748 19.7194 22.2183 20.8212 21.4059 21.6336C20.5935 22.4461 19.4916 22.9025 18.3427 22.9025H16.498V18.8557C16.498 18.0801 16.1899 17.3363 15.6415 16.7879C15.0931 16.2395 14.3494 15.9315 13.5738 15.9315C12.7983 15.9315 12.0545 16.2395 11.5061 16.7879C10.9577 17.3363 10.6497 18.0801 10.6497 18.8557V22.9025H8.80494C7.656 22.9025 6.55412 22.4461 5.7417 21.6336C4.92928 20.8212 4.47287 19.7194 4.47287 18.5705V7.92552M26.1476 11.7258L18.0683 2.8848C17.498 2.26025 16.8038 1.76136 16.0299 1.42006C15.2561 1.07877 14.4196 0.902527 13.5738 0.902527C12.7281 0.902527 11.8916 1.07877 11.1177 1.42006C10.3439 1.76136 9.64963 2.26025 9.0793 2.8848L1 11.7258"
                                                stroke="#FFFDF9" stroke-width="1.80503" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:;">
                                        <svg width="26" height="25" viewBox="0 0 26 25" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M20.5886 4.77921C20.853 4.89072 21.1115 5.01589 21.363 5.15414C21.4666 5.20943 21.5671 5.27026 21.6642 5.33635C23.8997 6.73788 24.4674 9.43234 24.5374 11.7449C24.5374 12.0953 24.5374 12.4456 24.5374 12.796V23.3565L19.9825 20.7251H17.2109C16.2806 20.8359 15.3446 20.8909 14.4078 20.8898C13.4044 20.8981 12.4016 20.8431 11.4051 20.7251C8.92788 20.4238 6.49963 19.646 5.25577 17.852M20.0735 4.08195C19.5403 3.34906 18.8448 2.74946 18.0413 2.33003C16.5423 1.57482 14.9083 1.12463 13.234 1.00557C12.4386 0.92849 11.5593 0.87948 10.6448 0.875977C8.41635 0.875977 6.0022 1.12124 4.06809 2.1829C3.96445 2.23819 3.86374 2.29901 3.76664 2.3651C1.53119 3.76664 0.963675 6.4611 0.893598 8.77363C0.893598 9.12401 0.875977 9.47439 0.875977 9.82477V20.3888L5.43096 17.7574C5.43096 17.7574 10.1086 17.9186 11.0196 17.9221C12.023 17.9304 13.0259 17.8754 14.0224 17.7574C17.2459 17.3685 20.3678 16.1632 20.9635 12.9782C21.1929 11.7428 21.3101 10.4891 21.3139 9.23256C21.3139 7.33699 21.0055 5.4064 20.0735 4.08195Z"
                                                stroke="white" stroke-width="1.75192" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:;">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M1.02905 14.2755L10.1614 18.8591C11.7131 19.6263 13.4219 19.6263 14.9737 18.8591L24.106 14.2755M1.02905 18.9536L10.1614 23.537C11.7131 24.3043 13.4219 24.3043 14.9737 23.537L24.106 18.9536M22.1724 4.89858L14.6283 1.48205C13.2897 0.877727 11.8374 0.877727 10.4988 1.48205L2.95472 4.89858C2.49689 5.10753 2.09975 5.50034 1.81861 6.02232C1.53747 6.5443 1.38637 7.16946 1.38637 7.81053C1.38637 8.45161 1.53747 9.07663 1.81861 9.59861C2.09975 10.1206 2.49689 10.5135 2.95472 10.7225L10.4035 14.0969C11.7932 14.7277 13.3021 14.7277 14.6918 14.0969L22.1406 10.7225C22.5996 10.518 22.9989 10.1288 23.2829 9.60952C23.5669 9.09022 23.7214 8.46664 23.7249 7.82555C23.7284 7.18445 23.5808 6.55778 23.3025 6.0331C23.0241 5.50843 22.6291 5.11187 22.1724 4.89858Z"
                                                stroke="#FFFDF9" stroke-width="2.05756" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:;">
                                        <svg width="22" height="21" viewBox="0 0 22 21" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M10.5719 1.13861C10.6315 0.953796 10.8929 0.953795 10.9525 1.13861L13.1081 7.82234C13.1348 7.90511 13.2119 7.96114 13.2989 7.96095L20.3216 7.9456C20.5158 7.94517 20.5966 8.19386 20.4392 8.30766L14.7487 12.4231C14.6782 12.474 14.6488 12.5647 14.6758 12.6474L16.8606 19.3216C16.921 19.5061 16.7094 19.6598 16.5526 19.5454L10.8801 15.4051C10.8099 15.3538 10.7145 15.3538 10.6443 15.4051L4.97183 19.5454C4.81498 19.6598 4.60344 19.5061 4.66385 19.3216L6.84858 12.6474C6.87563 12.5647 6.84617 12.474 6.7757 12.4231L1.0852 8.30766C0.92785 8.19386 1.00865 7.94517 1.20284 7.9456L8.22554 7.96095C8.31251 7.96114 8.38963 7.90511 8.41632 7.82234L10.5719 1.13861Z"
                                                fill="#F58D1D" stroke="white" stroke-width="2" />
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ++++++++++++ home01 section end +++++++++++++ -->

    <!-- ++++++++++++ home01 sidebar section start +++++++++++++ -->
    <div class="home01-cart-sidebar" id="cartSidebar">
        <div class="home01-cart-page">
            <div class="home01-cart-header" style="justify-content: flex-start;">
                <a href="home.html" style="color: #000; margin-right: 20px;">
                    <i class="fa-solid fa-chevron-left" id="cartClose"></i>
                </a>
                <h3>Cart</h3>
            </div>
            <div class="home01-cart-items">
                <div class="cart-item">
                    {{-- <img src="images/suggest-img-01.png"> --}}
                    <img src="{{ asset('qrmenu/images/suggest-img-01.png') }}" alt="">

                    <div class="item-text">
                        <h4>Pansi Restaurant</h4>
                        <span class="price">Rs19.98</span>
                    </div>
                    <div class="item-action">
                        <span class="remove">
                            <i class="fa fa-xmark close" id="closeBtn"></i>
                        </span>
                        <div class="home01-qty-box">
                            <button class="count">-</button>
                            <span class="countNum">02</span>
                            <button class="count">+</button>
                        </div>
                    </div>
                </div>


                <div class="cart-item">
                    {{-- <img src="images/suggest-img-02.png"> --}}
                    <img src="{{ asset('qrmenu/images/suggest-img-02.png') }}" alt="">
                    <div class="item-text">
                        <h4>American Spicy Burger Shop</h4>
                        <span class="price">Rs12.99</span>
                    </div>
                    <div class="item-action">
                        <span class="remove">
                            <i class="fa fa-xmark close" id="closeBtn"></i>
                        </span>
                        <div class="home01-qty-box">
                            <button class="count">-</button>
                            <span class="countNum">01</span>
                            <button class="count">+</button>
                        </div>
                    </div>
                </div>


                <div class="cart-item">
                    {{-- <img src="images/suggest-img-03.png"> --}}
                    <img src="{{ asset('qrmenu/images/suggest-img-03.png') }}" alt="">
                    <div class="item-text">
                        <h4>Cafenio Coffee Club</h4>
                        <span class="price">Rs12.99</span>
                    </div>
                    <div class="item-action">
                        <span class="remove">
                            <i class="fa fa-xmark close" id="closeBtn"></i>
                        </span>
                        <div class="home01-qty-box">
                            <button class="count">-</button>
                            <span class="countNum">01</span>
                            <button class="count">+</button>
                        </div>
                    </div>
                </div>

                
                <div class="cart-item">
                    {{-- <img src="images/suggest-img-03.png"> --}}
                    <img src="{{ asset('qrmenu/images/suggest-img-03.png') }}" alt="">
                    <div class="item-text">
                        <h4>Cafenio Coffee Club</h4>
                        <span class="price">Rs12.99</span>
                    </div>
                    <div class="item-action">
                        <span class="remove">
                            <i class="fa fa-xmark close" id="closeBtn"></i>
                        </span>
                        <div class="home01-qty-box">
                            <button class="count">-</button>
                            <span class="countNum">01</span>
                            <button class="count">+</button>
                        </div>
                    </div>
                </div>
                
                <div class="cart-item">
                    {{-- <img src="images/suggest-img-03.png"> --}}
                    <img src="{{ asset('qrmenu/images/suggest-img-03.png') }}" alt="">
                    <div class="item-text">
                        <h4>Cafenio Coffee Club</h4>
                        <span class="price">Rs12.99</span>
                    </div>
                    <div class="item-action">
                        <span class="remove">
                            <i class="fa fa-xmark close" id="closeBtn"></i>
                        </span>
                        <div class="home01-qty-box">
                            <button class="count">-</button>
                            <span class="countNum">01</span>
                            <button class="count">+</button>
                        </div>
                    </div>
                </div>
                
                <div class="cart-item">
                    {{-- <img src="images/suggest-img-03.png"> --}}
                    <img src="{{ asset('qrmenu/images/suggest-img-03.png') }}" alt="">
                    <div class="item-text">
                        <h4>Cafenio Coffee Club</h4>
                        <span class="price">Rs12.99</span>
                    </div>
                    <div class="item-action">
                        <span class="remove">
                            <i class="fa fa-xmark close" id="closeBtn"></i>
                        </span>
                        <div class="home01-qty-box">
                            <button class="count">-</button>
                            <span class="countNum">01</span>
                            <button class="count">+</button>
                        </div>
                    </div>
                </div>
                
                <div class="cart-item">
                    {{-- <img src="images/suggest-img-03.png"> --}}
                    <img src="{{ asset('qrmenu/images/suggest-img-03.png') }}" alt="">
                    <div class="item-text">
                        <h4>Cafenio Coffee Club</h4>
                        <span class="price">Rs12.99</span>
                    </div>
                    <div class="item-action">
                        <span class="remove">
                            <i class="fa fa-xmark close" id="closeBtn"></i>
                        </span>
                        <div class="home01-qty-box">
                            <button class="count">-</button>
                            <span class="countNum">01</span>
                            <button class="count">+</button>
                        </div>
                    </div>
                </div>
                
                <div class="cart-item">
                    {{-- <img src="images/suggest-img-03.png"> --}}
                    <img src="{{ asset('qrmenu/images/suggest-img-03.png') }}" alt="">
                    <div class="item-text">
                        <h4>Cafenio Coffee Club</h4>
                        <span class="price">Rs12.99</span>
                    </div>
                    <div class="item-action">
                        <span class="remove">
                            <i class="fa fa-xmark close" id="closeBtn"></i>
                        </span>
                        <div class="home01-qty-box">
                            <button class="count">-</button>
                            <span class="countNum">01</span>
                            <button class="count">+</button>
                        </div>
                    </div>
                </div>




            </div>
            <!-- <div class="home01-promo-box">
                <input class="promocode" type="text" placeholder="Promo Code">
                <button id="openOfferBtn">Apply</button>
            </div>
            <div class="home01-view-promo">
                <a href="promo.html">View Promo Code</a>
            </div> -->
            <div class="home01-price-box">
                <!-- <div class="price-row">
                    <span>Subtotal</span>
                    <span>₹ 45.99 </span>
                </div> -->

                <!-- <div class="price-row">
                    <span>Shipping</span>
                    <span>₹ 4.99  </span>
                </div> -->

                <div class="price-row total">
                    <span>Total (4 items)</span>
                    <span>₹ 50.98  </span>
                </div>

            </div>
            <div class="home01-checkout-btn">
                <button class="checkout-btn">
                    Order Now
                </button>
            </div>
        </div>
    </div>

    <div class="offer-popoup-box">
        <div class="offer-overlay" id="offerOverlayBtn">
            <div class="offer-popup">
                <div class="offer-close" id="closeOfferBtn">
                    ✕
                </div>
                <div class="offer-content">
                    <h2>Hurry Offers!</h2>
                    <h3 class="coupon">#1243CD2</h3>
                    <p>Use the coupon get 25% discount</p>
                    <button class="offer-btn">GOT IT</button>
                </div>

            </div>

        </div>
    </div>


