@extends('qrtheme.' . request()->tenant->qr_theme . '.layouts.app')
<!-- ++++++++++++ home01 section start +++++++++++++ -->

<div class="phone">

  <!-- ══════════════════════════════════
       SCREEN 1 — HOME
  ══════════════════════════════════ -->
  <div id="screen-home" class="screen active">
    <!-- Header -->
    <div class="home-header white-bg">
      <div class="home-title">Daily<br>Grocery Food</div>
      <div class="search-pill" onclick="goTo('screen-search')">
        <svg width="22" height="22" fill="none" stroke="#1a2340" stroke-width="2.2" stroke-linecap="round"><circle cx="10" cy="10" r="6"/><line x1="15" y1="15" x2="20" y2="20"/></svg>
      </div>
    </div>

    <!-- Category pills -->
    <div class="white-bg" style="padding-bottom:4px">
      <div class="pills-row">
        <button class="pill active" onclick="filterCategory(this,'fruits')">Fruits</button>
        <button class="pill inactive" onclick="filterCategory(this,'fastfood')">Fast-food</button>
        <button class="pill inactive" onclick="filterCategory(this,'vegetables')">Vegetables</button>
        <button class="pill inactive" onclick="filterCategory(this,'drinks')">Drinks</button>
      </div>
    </div>

    <!-- Content card -->
    <div style="background:#fff; border-radius:30px 30px 0 0; padding-top:20px;">
      <div class="section-heading">
        <h3>Popular Fruits</h3>
        <span class="see-all" onclick="goTo('screen-fruits')">See all</span>
      </div>

      <div class="product-grid" id="home-grid">
        <!-- filled by JS -->
      </div>
    </div>

    <!-- Bottom Nav -->
    <div class="bottom-nav">
      <div class="nav-item active" onclick="goTo('screen-home')">
        <svg class="nav-icon" width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        <span class="nav-label">Home</span>
      </div>
      <div class="nav-item" onclick="goTo('screen-orders')">
        <svg class="nav-icon" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="4"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="13" y2="16"/></svg>
        <span class="nav-label">Order</span>
      </div>
      <div class="nav-item" onclick="goTo('screen-cart')" style="position:relative">
        <div style="position:relative">
          <svg class="nav-icon" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
          <div class="cart-badge" id="cart-badge">3</div>
        </div>
        <span class="nav-label">My Cart</span>
      </div>
      <div class="nav-item">
        <svg class="nav-icon" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="5" cy="5" r="2"/><circle cx="12" cy="5" r="2"/><circle cx="19" cy="5" r="2"/><circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="12" cy="19" r="2"/><circle cx="19" cy="19" r="2"/></svg>
        <span class="nav-label">More</span>
      </div>
    </div>
  </div>


  <!-- ══════════════════════════════════
       SCREEN 2 — FRUITS LIST
  ══════════════════════════════════ -->
  <div id="screen-fruits" class="screen hidden-right">
    <div class="dark-header">
      <div class="header-row">
        <button class="back-btn" onclick="goBack('screen-home')">
          <svg width="18" height="18" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round"><polyline points="11,4 5,9 11,14"/></svg>
        </button>
        <div class="header-title">Fruits</div>
        <div style="width:42px"></div>
      </div>
    </div>

    <div style="background:#fff; border-radius:30px 30px 0 0; padding-top:20px; min-height: calc(100vh - 100px);">
      <div class="product-grid" id="fruits-grid" style="padding-bottom:40px;"></div>
    </div>
  </div>


  <!-- ══════════════════════════════════
       SCREEN 3 — PRODUCT DETAIL
  ══════════════════════════════════ -->
  <div id="screen-detail" class="screen hidden-right">
    <div class="detail-hero">
      <button class="back-btn detail-back" id="detail-back-btn">
        <svg width="18" height="18" fill="none" stroke="#1a2340" stroke-width="2.2" stroke-linecap="round"><polyline points="11,4 5,9 11,14"/></svg>
      </button>
      <img id="detail-img" src="" alt="">
    </div>
    <div class="detail-body">
      <div class="detail-top">
        <div>
          <div class="detail-name" id="detail-name"></div>
          <div class="detail-avail">Available in stock</div>
        </div>
        <div class="qty-controls">
          <button class="qty-btn" onclick="changeDetailQty(-1)">−</button>
          <span class="qty-val" id="detail-qty">1</span>
          <button class="qty-btn" onclick="changeDetailQty(1)">+</button>
        </div>
      </div>

      <div class="detail-section-title">Product Description</div>
      <div class="detail-desc">Fresh, handpicked produce sourced daily from local farms. Packed with vitamins and natural goodness to keep you healthy and energized throughout the day.</div>

      <div class="detail-section-title">Product Reviews</div>
      <div class="review-card">
        <div class="reviewer-avatar" style="background:#f0e6d3; display:flex;align-items:center;justify-content:center;font-size:20px;">👩</div>
        <div class="reviewer-info">
          <div style="display:flex;justify-content:space-between">
            <div class="reviewer-name">Victor Flexin</div>
            <div class="reviewer-date">18 Sep, 2023</div>
          </div>
          <div class="stars">★★★★★</div>
          <div class="reviewer-text">Absolutely fresh and delicious. Will definitely order again next week!</div>
        </div>
      </div>

      <div class="detail-section-title">Similar Products</div>
      <div class="pills-row" style="padding:0 0 20px">
        <div class="product-card" style="padding:10px;width:140px;flex-shrink:0" id="similar-1"></div>
        <div class="product-card" style="padding:10px;width:140px;flex-shrink:0" id="similar-2"></div>
      </div>
    </div>

    <div class="detail-footer">
      <div>
        <div class="detail-price" id="detail-price"></div>
        <div style="font-size:12px;color:rgba(255,255,255,.5);margin-top:2px">per kg</div>
      </div>
      <button class="add-cart-btn" onclick="addToCartFromDetail()">Add to cart</button>
    </div>
  </div>


  <!-- ══════════════════════════════════
       SCREEN 4 — SEARCH
  ══════════════════════════════════ -->
  <div id="screen-search" class="screen hidden-right">
    <div class="dark-header" style="padding-bottom:8px">
      <div class="header-row">
        <button class="back-btn" onclick="goBack('screen-home')">
          <svg width="18" height="18" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round"><polyline points="11,4 5,9 11,14"/></svg>
        </button>
        <div class="header-title">Search</div>
        <div style="width:42px"></div>
      </div>
    </div>
    <div class="search-bar-wrap">
      <svg width="18" height="18" fill="none" stroke="rgba(255,255,255,.6)" stroke-width="2" stroke-linecap="round"><circle cx="8" cy="8" r="5"/><line x1="12" y1="12" x2="17" y2="17"/></svg>
      <input type="text" placeholder="Search products…" id="search-input" oninput="runSearch(this.value)">
      <button class="filter-icon-btn" onclick="toggleFilter()">
        <svg width="16" height="16" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"><line x1="2" y1="5" x2="14" y2="5"/><line x1="4" y1="9" x2="12" y2="9"/><line x1="6" y1="13" x2="10" y2="13"/></svg>
      </button>
    </div>

    <!-- Search results -->
    <div id="search-results-wrap" style="display:none">
      <div style="background:#fff; border-radius:30px 30px 0 0; margin-top:16px; min-height:500px; padding:20px 24px 100px;">
        <div class="product-grid" id="search-results-grid" style="padding:0"></div>
      </div>
    </div>

    <!-- Filter panel -->
    <div id="filter-panel" style="background:#fff; border-radius:30px 30px 0 0; margin-top:16px; min-height:500px; padding:24px;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div class="filter-section-title" style="margin:0">Filter</div>
        <button class="filter-reset" onclick="resetFilter()">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M1 4v6h6"/><path d="M23 20v-6h-6"/><path d="M20.49 9A9 9 0 005.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 013.51 15"/></svg>
        </button>
      </div>

      <div class="filter-section-title">Price Range</div>
      <div class="range-wrap">
        <div class="range-histogram">
          <div style="height:30%"></div><div style="height:50%"></div><div style="height:70%"></div>
          <div style="height:90%"></div><div style="height:100%"></div><div style="height:85%"></div>
          <div style="height:75%"></div><div style="height:60%"></div><div style="height:45%"></div>
          <div style="height:35%"></div><div style="height:55%"></div><div style="height:40%"></div>
        </div>
        <input type="range" min="5" max="80" value="10" id="price-min">
        <input type="range" min="5" max="80" value="50" id="price-max" style="margin-top:6px">
        <div class="range-labels">
          <span id="price-min-label">$10</span>
          <span id="price-max-label">$50</span>
        </div>
      </div>

      <div class="filter-section-title">Categories</div>
      <div class="pills-row" style="padding:0 0 20px">
        <button class="pill active" onclick="togglePill(this)">Fruits</button>
        <button class="pill inactive" onclick="togglePill(this)">Fast-food</button>
        <button class="pill inactive" onclick="togglePill(this)">Vegetables</button>
        <button class="pill inactive" onclick="togglePill(this)">Drinks</button>
      </div>

      <div class="filter-section-title">Recently Searched</div>
      <div class="recent-tags">
        <div class="tag active">Fresh fruit</div>
        <div class="tag inactive">Fresh vegetable</div>
        <div class="tag inactive">Fast-food</div>
        <div class="tag inactive">Cold drinks</div>
      </div>

      <button class="apply-btn" onclick="applyFilter()">Apply Now</button>
    </div>
  </div>


  <!-- ══════════════════════════════════
       SCREEN 5 — CART
  ══════════════════════════════════ -->
  <div id="screen-cart" class="screen hidden-right">
    <div class="home-header">
      <div style="display:flex;align-items:center;gap:14px">
        <button class="back-btn" style="border-color:#ddd;color:#1a2340" onclick="goBack('screen-home')">
          <svg width="18" height="18" fill="none" stroke="#1a2340" stroke-width="2.2" stroke-linecap="round"><polyline points="11,4 5,9 11,14"/></svg>
        </button>
        <div style="font-family:'Nunito',sans-serif;font-size:20px;font-weight:900;color:var(--navy)">My Cart</div>
      </div>
    </div>

    <div id="cart-items-list"></div>

    <div class="cart-total-area">
      <div class="total-row">
        <div class="total-label">Total amount</div>
        <div class="total-val" id="cart-total-display">$50.18</div>
      </div>
    </div>
    <button class="checkout-btn" onclick="checkout()">Checkout</button>

    <!-- Bottom Nav (cart active) -->
    <div class="bottom-nav">
      <div class="nav-item" onclick="goTo('screen-home')">
        <svg class="nav-icon" width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        <span class="nav-label">Home</span>
      </div>
      <div class="nav-item" onclick="goTo('screen-orders')">
        <svg class="nav-icon" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="4"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="13" y2="16"/></svg>
        <span class="nav-label">Order</span>
      </div>
      <div class="nav-item active">
        <svg class="nav-icon" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
        <span class="nav-label">My Cart</span>
      </div>
      <div class="nav-item">
        <svg class="nav-icon" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="5" cy="5" r="2"/><circle cx="12" cy="5" r="2"/><circle cx="19" cy="5" r="2"/><circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="12" cy="19" r="2"/><circle cx="19" cy="19" r="2"/></svg>
        <span class="nav-label">More</span>
      </div>
    </div>
  </div>


  <!-- ══════════════════════════════════
       SCREEN 6 — ORDERS
  ══════════════════════════════════ -->
  <div id="screen-orders" class="screen hidden-right">
    <div class="home-header">
      <div class="home-title">Daily<br>Grocery Food</div>
      <div class="search-pill" onclick="goTo('screen-search')">
        <svg width="22" height="22" fill="none" stroke="#1a2340" stroke-width="2.2" stroke-linecap="round"><circle cx="10" cy="10" r="6"/><line x1="15" y1="15" x2="20" y2="20"/></svg>
      </div>
    </div>
    <div style="padding:0 24px 16px;background:#fff;">
      <div class="pills-row" style="padding:0;gap:10px">
        <button class="pill active" onclick="togglePill(this)">All Order</button>
        <button class="pill inactive" onclick="togglePill(this)">Pending</button>
        <button class="pill inactive" onclick="togglePill(this)">Processing</button>
        <button class="pill inactive" onclick="togglePill(this)">Delivered</button>
      </div>
    </div>

    <div id="orders-list" style="padding-top:16px;padding-bottom:100px;background:#fff;min-height:600px;"></div>

    <!-- Bottom Nav (order active) -->
    <div class="bottom-nav">
      <div class="nav-item" onclick="goTo('screen-home')">
        <svg class="nav-icon" width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        <span class="nav-label">Home</span>
      </div>
      <div class="nav-item active">
        <svg class="nav-icon" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="4"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="13" y2="16"/></svg>
        <span class="nav-label">Order</span>
      </div>
      <div class="nav-item" onclick="goTo('screen-cart')" style="position:relative">
        <svg class="nav-icon" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
        <span class="nav-label">My Cart</span>
      </div>
      <div class="nav-item">
        <svg class="nav-icon" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="5" cy="5" r="2"/><circle cx="12" cy="5" r="2"/><circle cx="19" cy="5" r="2"/><circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="12" cy="19" r="2"/><circle cx="19" cy="19" r="2"/></svg>
        <span class="nav-label">More</span>
      </div>
    </div>
  </div>

</div><!-- /phone -->
