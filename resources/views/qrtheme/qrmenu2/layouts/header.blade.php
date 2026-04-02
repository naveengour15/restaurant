<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>Daily Grocery Food</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --navy: #1a2340;
    --orange: #f4622a;
    --orange-light: #ff7846;
    --bg: #f5f5f7;
    --white: #ffffff;
    --gray: #9aa0ac;
    --card-bg: #efefef;
    --text: #1a2340;
    --radius: 20px;
    --nav-h: 70px;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: #2a2a3e;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
  }

  /* Phone Shell */
  .phone {
    width: 390px;
    height: 844px;
    background: var(--bg);
    border-radius: 50px;
    overflow: hidden;
    position: relative;
    box-shadow: 0 40px 80px rgba(0,0,0,.6), 0 0 0 1px rgba(255,255,255,.08);
  }

  /* Screens */
  .screen {
    position: absolute;
    inset: 0;
    overflow-y: auto;
    overflow-x: hidden;
    transition: transform .45s cubic-bezier(.77,0,.175,1), opacity .35s ease;
    scrollbar-width: none;
  }
  .screen::-webkit-scrollbar { display: none; }

  .screen.hidden-right  { transform: translateX(100%); opacity: 0; pointer-events: none; }
  .screen.hidden-left   { transform: translateX(-100%); opacity: 0; pointer-events: none; }
  .screen.active        { transform: translateX(0); opacity: 1; }

  /* Dark Header */
  .dark-header {
    background: var(--navy);
    padding: 52px 24px 24px;
    position: relative;
    overflow: hidden;
  }
  .dark-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200'%3E%3Ccircle cx='30' cy='30' r='60' fill='none' stroke='rgba(255,255,255,.04)' stroke-width='1'/%3E%3Ccircle cx='170' cy='150' r='80' fill='none' stroke='rgba(255,255,255,.04)' stroke-width='1'/%3E%3Ccircle cx='150' cy='50' r='40' fill='none' stroke='rgba(255,255,255,.03)' stroke-width='1'/%3E%3C/svg%3E") no-repeat center/cover;
  }

  /* Back button */
  .back-btn {
    width: 42px; height: 42px;
    border-radius: 14px;
    border: 1.5px solid rgba(255,255,255,.2);
    background: transparent;
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: background .2s, transform .15s;
    position: relative; z-index: 1;
    flex-shrink: 0;
  }
  .back-btn:active { transform: scale(.92); background: rgba(255,255,255,.1); }

  .header-row {
    display: flex; align-items: center; justify-content: space-between;
    position: relative; z-index: 1;
  }

  .header-title {
    font-family: 'Nunito', sans-serif;
    font-size: 15px; font-weight: 700;
    color: #fff; letter-spacing: .3px;
  }

  /* Home Header */
  .home-header {
    background: var(--white);
    padding: 52px 24px 16px;
    display: flex; align-items: flex-start; justify-content: space-between;
  }
  .home-title {
    font-family: 'Nunito', sans-serif;
    font-size: 30px; font-weight: 900;
    color: var(--navy); line-height: 1.15;
  }
  .search-pill {
    width: 52px; height: 52px;
    border-radius: 50%;
    background: var(--bg);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: transform .15s, box-shadow .2s;
    flex-shrink: 0; margin-top: 4px;
  }
  .search-pill:active { transform: scale(.92); }

  /* Category pills */
  .pills-row {
    display: flex; gap: 10px;
    padding: 0 24px 20px;
    overflow-x: auto; scrollbar-width: none;
  }
  .pills-row::-webkit-scrollbar { display: none; }
  .pill {
    flex-shrink: 0;
    padding: 9px 20px;
    border-radius: 30px;
    font-size: 14px; font-weight: 700;
    cursor: pointer;
    transition: transform .15s, box-shadow .2s;
    border: none;
  }
  .pill.active { background: var(--navy); color: #fff; }
  .pill.inactive { background: var(--bg); color: var(--navy); }
  .pill:active { transform: scale(.94); }

  /* Section heading */
  .section-heading {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 24px 14px;
  }
  .section-heading h3 {
    font-family: 'Nunito', sans-serif;
    font-size: 18px; font-weight: 800; color: var(--navy);
  }
  .see-all { font-size: 13px; color: var(--gray); font-weight: 600; cursor: pointer; }

  /* Product Grid */
  .product-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    padding: 0 24px 100px;
  }

  .product-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 14px;
    cursor: pointer;
    transition: transform .2s, box-shadow .2s;
    animation: fadeUp .4s both;
    position: relative;
    overflow: hidden;
  }
  .product-card:active { transform: scale(.97); }
  .product-card:hover { box-shadow: 0 8px 24px rgba(26,35,64,.1); }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .product-card:nth-child(1) { animation-delay: .05s; }
  .product-card:nth-child(2) { animation-delay: .1s; }
  .product-card:nth-child(3) { animation-delay: .15s; }
  .product-card:nth-child(4) { animation-delay: .2s; }
  .product-card:nth-child(5) { animation-delay: .25s; }
  .product-card:nth-child(6) { animation-delay: .3s; }

  .product-img-wrap {
    background: var(--bg);
    border-radius: 14px;
    height: 110px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 10px; overflow: hidden;
  }
  .product-img-wrap img {
    width: 85px; height: 85px; object-fit: contain;
    transition: transform .3s;
  }
  .product-card:hover .product-img-wrap img { transform: scale(1.08); }

  .product-name {
    font-family: 'Nunito', sans-serif;
    font-size: 15px; font-weight: 800; color: var(--navy);
    margin-bottom: 2px;
  }
  .product-cal { font-size: 12px; color: var(--gray); margin-bottom: 8px; }
  .product-footer { display: flex; align-items: center; justify-content: space-between; }
  .product-price {
    font-size: 15px; font-weight: 800; color: var(--orange);
  }
  .product-price span { font-size: 11px; font-weight: 600; color: var(--gray); }

  .add-btn {
    width: 32px; height: 32px;
    background: var(--orange);
    border-radius: 10px;
    border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 20px; line-height: 1;
    transition: transform .15s, background .2s;
    flex-shrink: 0;
  }
  .add-btn:active { transform: scale(.88); background: var(--orange-light); }

  /* Bottom Nav */
  .bottom-nav {
    position: absolute; bottom: 0; left: 0; right: 0;
    height: var(--nav-h);
    background: var(--navy);
    display: flex; align-items: center;
    padding: 0 10px 10px;
    z-index: 100;
  }
  .nav-item {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: 4px; cursor: pointer;
    padding: 8px 0;
    transition: transform .15s;
  }
  .nav-item:active { transform: scale(.92); }
  .nav-icon { color: rgba(255,255,255,.4); transition: color .2s; }
  .nav-item.active .nav-icon { color: #fff; }
  .nav-label { font-size: 11px; color: rgba(255,255,255,.4); font-weight: 600; }
  .nav-item.active .nav-label { color: #fff; }

  /* ─── PRODUCT DETAIL ─────────────────── */
  #screen-detail { background: var(--bg); }
  .detail-hero {
    background: var(--bg);
    height: 280px;
    display: flex; align-items: center; justify-content: center;
    position: relative;
    overflow: hidden;
  }
  .detail-hero img {
    width: 220px; object-fit: contain;
    animation: heroFloat 3s ease-in-out infinite;
  }
  @keyframes heroFloat {
    0%,100% { transform: translateY(0); }
    50%      { transform: translateY(-10px); }
  }
  .detail-back { position: absolute; top: 52px; left: 20px; }

  .detail-body {
    background: var(--white);
    border-radius: 30px 30px 0 0;
    padding: 28px 24px 120px;
    margin-top: -20px; position: relative;
  }
  .detail-top { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 4px; }
  .detail-name {
    font-family: 'Nunito', sans-serif;
    font-size: 26px; font-weight: 900; color: var(--navy);
  }
  .qty-controls { display: flex; align-items: center; gap: 10px; }
  .qty-btn {
    width: 36px; height: 36px;
    border-radius: 50%; border: none;
    background: var(--navy); color: #fff;
    font-size: 20px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: transform .15s;
  }
  .qty-btn:active { transform: scale(.88); }
  .qty-val { font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 16px; color: var(--navy); }
  .detail-avail { font-size: 13px; color: var(--gray); margin-bottom: 20px; }
  .detail-section-title {
    font-family: 'Nunito', sans-serif;
    font-size: 17px; font-weight: 800; color: var(--navy);
    margin-bottom: 8px;
  }
  .detail-desc { font-size: 14px; color: var(--gray); line-height: 1.7; margin-bottom: 20px; }
  .review-card { display: flex; gap: 12px; margin-bottom: 16px; }
  .reviewer-avatar { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; flex-shrink: 0; background: #ddd; }
  .reviewer-info { flex: 1; }
  .reviewer-name { font-weight: 700; font-size: 14px; color: var(--navy); }
  .reviewer-date { font-size: 12px; color: var(--gray); }
  .stars { color: var(--orange); font-size: 13px; margin: 2px 0 4px; }
  .reviewer-text { font-size: 13px; color: var(--gray); line-height: 1.5; }

  .detail-footer {
    position: absolute; bottom: 0; left: 0; right: 0;
    background: var(--navy);
    padding: 16px 24px 24px;
    display: flex; align-items: center; justify-content: space-between;
    border-radius: 24px 24px 0 0;
  }
  .detail-price { font-family: 'Nunito', sans-serif; font-size: 24px; font-weight: 900; color: #fff; }
  .detail-price span { font-size: 13px; font-weight: 500; color: rgba(255,255,255,.5); }
  .add-cart-btn {
    background: var(--white);
    color: var(--navy);
    border: none; border-radius: 30px;
    padding: 14px 28px;
    font-family: 'Nunito', sans-serif;
    font-size: 15px; font-weight: 800;
    cursor: pointer;
    transition: transform .15s, box-shadow .2s;
  }
  .add-cart-btn:active { transform: scale(.95); }

  /* ─── SEARCH SCREEN ─────────────────── */
  #screen-search { background: var(--navy); }
  .search-inner { background: var(--white); border-radius: 30px 30px 0 0; min-height: calc(100% - 130px); padding: 24px; }

  .search-bar-wrap {
    display: flex; align-items: center;
    background: rgba(255,255,255,.12);
    border-radius: 30px;
    padding: 12px 18px;
    margin: 16px 24px 0;
    gap: 10px;
  }
  .search-bar-wrap input {
    flex: 1; border: none; background: transparent;
    font-size: 15px; color: #fff; outline: none;
    font-family: 'Plus Jakarta Sans', sans-serif;
  }
  .search-bar-wrap input::placeholder { color: rgba(255,255,255,.5); }

  .filter-section-title {
    font-family: 'Nunito', sans-serif;
    font-size: 18px; font-weight: 800; color: var(--navy);
    margin-bottom: 16px;
  }
  .filter-reset { background: none; border: none; cursor: pointer; color: var(--gray); }

  /* Range slider */
  .range-wrap { margin-bottom: 24px; }
  .range-bar { position: relative; height: 60px; margin-bottom: 8px; }
  .range-histogram {
    display: flex; align-items: flex-end; gap: 3px;
    height: 40px; padding-bottom: 4px;
  }
  .range-histogram div {
    flex: 1; background: #e0e0e8; border-radius: 3px 3px 0 0;
    transition: background .3s;
  }
  input[type=range] {
    -webkit-appearance: none; width: 100%; height: 3px;
    background: var(--navy); border-radius: 3px; outline: none;
    cursor: pointer;
  }
  input[type=range]::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 20px; height: 20px; border-radius: 50%;
    background: var(--navy);
    box-shadow: 0 2px 8px rgba(26,35,64,.3);
    transition: transform .15s;
  }
  input[type=range]::-webkit-slider-thumb:active { transform: scale(1.2); }
  .range-labels { display: flex; justify-content: space-between; font-size: 13px; color: var(--gray); font-weight: 600; }

  .recent-tags { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px; }
  .tag {
    padding: 10px 18px; border-radius: 30px;
    font-size: 14px; font-weight: 700;
    cursor: pointer; transition: transform .15s;
  }
  .tag.active { background: var(--navy); color: #fff; }
  .tag.inactive { background: var(--bg); color: var(--navy); }
  .tag:active { transform: scale(.93); }

  .apply-btn {
    width: 100%; padding: 16px;
    background: var(--navy); color: #fff;
    border: none; border-radius: 30px;
    font-family: 'Nunito', sans-serif;
    font-size: 16px; font-weight: 800;
    cursor: pointer; transition: transform .15s, box-shadow .2s;
    margin-top: 8px;
  }
  .apply-btn:active { transform: scale(.97); }

  /* Search results grid */
  .search-results-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 24px 0;
  }
  .search-results-title { font-family: 'Nunito', sans-serif; font-size: 15px; font-weight: 700; color: rgba(255,255,255,.7); }
  .filter-icon-btn {
    width: 36px; height: 36px;
    border-radius: 12px;
    background: rgba(255,255,255,.12);
    border: none; color: #fff; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
  }

  /* ─── CART ─────────────────── */
  #screen-cart { background: var(--white); }
  .cart-header { padding: 52px 24px 20px; }
  .cart-title { font-family: 'Nunito', sans-serif; font-size: 24px; font-weight: 900; color: var(--navy); }

  .cart-item {
    display: flex; align-items: center;
    background: var(--bg);
    border-radius: var(--radius);
    padding: 14px;
    margin: 0 24px 12px;
    gap: 14px;
    transition: transform .2s;
    animation: fadeUp .3s both;
    position: relative; overflow: hidden;
  }
  .cart-item-img { width: 60px; height: 60px; object-fit: contain; flex-shrink: 0; }
  .cart-item-info { flex: 1; }
  .cart-item-name { font-family: 'Nunito', sans-serif; font-size: 16px; font-weight: 800; color: var(--navy); }
  .cart-item-cal { font-size: 12px; color: var(--gray); margin-bottom: 4px; }
  .cart-item-price { font-size: 16px; font-weight: 800; color: var(--orange); }
  .cart-item-price span { font-size: 11px; color: var(--gray); font-weight: 600; }

  .cart-qty-col { display: flex; flex-direction: column; align-items: center; gap: 6px; }
  .cart-qty-btn {
    width: 26px; height: 26px; border-radius: 8px;
    border: none; background: var(--white);
    color: var(--navy); font-size: 18px;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    transition: transform .12s;
  }
  .cart-qty-btn:active { transform: scale(.86); }
  .cart-qty-val {
    width: 32px; height: 32px;
    background: var(--navy); border-radius: 10px;
    color: #fff; font-family: 'Nunito', sans-serif;
    font-size: 14px; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
  }

  /* Swipe delete hint */
  .delete-reveal {
    position: absolute; right: 0; top: 0; bottom: 0;
    background: var(--orange);
    width: 70px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 0 var(--radius) var(--radius) 0;
    transform: translateX(100%);
    transition: transform .3s;
  }
  .cart-item.swiped .delete-reveal { transform: translateX(0); }

  .cart-total-area {
    margin: 16px 24px 0;
    padding: 20px;
    background: var(--bg);
    border-radius: var(--radius);
  }
  .total-row { display: flex; justify-content: space-between; align-items: center; }
  .total-label { font-size: 14px; color: var(--gray); font-weight: 600; }
  .total-val { font-family: 'Nunito', sans-serif; font-size: 18px; font-weight: 900; color: var(--navy); }

  .checkout-btn {
    display: block; margin: 16px 24px 100px;
    width: calc(100% - 48px);
    padding: 18px;
    background: var(--navy); color: #fff;
    border: none; border-radius: 30px;
    font-family: 'Nunito', sans-serif;
    font-size: 16px; font-weight: 800;
    cursor: pointer; transition: transform .15s, box-shadow .2s;
  }
  .checkout-btn:active { transform: scale(.97); }

  /* ─── ORDER LIST ─────────────────── */
  #screen-orders { background: var(--white); }
  .order-item {
    display: flex; align-items: center;
    background: var(--bg); border-radius: var(--radius);
    padding: 14px; margin: 0 24px 12px;
    gap: 14px; animation: fadeUp .35s both;
  }
  .order-item img { width: 56px; height: 56px; object-fit: contain; }
  .order-item-info { flex: 1; }
  .order-item-name { font-family: 'Nunito', sans-serif; font-size: 16px; font-weight: 800; color: var(--navy); }
  .order-item-date { font-size: 12px; color: var(--gray); margin-bottom: 4px; }
  .order-item-price { font-size: 14px; font-weight: 700; color: var(--orange); }
  .status-badge {
    padding: 7px 14px; border-radius: 20px;
    background: var(--bg); border: 1.5px solid #ddd;
    font-size: 12px; font-weight: 700; color: var(--navy);
    flex-shrink: 0;
  }

  /* ─── SUCCESS MODAL ─────────────────── */
  .modal-overlay {
    position: absolute; inset: 0;
    background: rgba(26,35,64,.5);
    backdrop-filter: blur(4px);
    display: flex; align-items: center; justify-content: center;
    z-index: 200;
    animation: fadeIn .3s;
  }
  @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
  .modal-card {
    background: #fff;
    border-radius: 28px;
    margin: 0 24px;
    padding: 40px 28px 32px;
    text-align: center;
    position: relative;
    overflow: hidden;
    animation: popIn .4s cubic-bezier(.17,.67,.34,1.4);
  }
  @keyframes popIn {
    from { transform: scale(.7); opacity: 0; }
    to   { transform: scale(1); opacity: 1; }
  }
  .confetti-dot {
    position: absolute; width: 8px; height: 8px;
    border-radius: 50%; background: var(--orange);
    animation: confettiFly 1.2s ease-out both;
  }
  @keyframes confettiFly {
    from { opacity: 1; }
    to   { opacity: 0; transform: translate(var(--tx), var(--ty)) rotate(var(--r)); }
  }
  .success-icon-wrap {
    width: 100px; height: 100px;
    background: var(--bg); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 24px;
    animation: iconBounce .6s .2s cubic-bezier(.17,.67,.34,1.5) both;
  }
  @keyframes iconBounce { from { transform: scale(0); } to { transform: scale(1); } }
  .success-title {
    font-family: 'Nunito', sans-serif;
    font-size: 26px; font-weight: 900; color: var(--navy);
    margin-bottom: 8px;
  }
  .success-sub { font-size: 14px; color: var(--gray); line-height: 1.6; margin-bottom: 28px; }
  .track-btn {
    width: 100%; padding: 16px;
    background: var(--navy); color: #fff;
    border: none; border-radius: 30px;
    font-family: 'Nunito', sans-serif;
    font-size: 15px; font-weight: 800;
    cursor: pointer; margin-bottom: 14px;
    transition: transform .15s;
  }
  .track-btn:active { transform: scale(.97); }
  .go-back-link {
    font-size: 15px; font-weight: 700; color: var(--navy);
    cursor: pointer; display: block;
  }

  /* ─── UTILITIES ─────────────────── */
  .white-bg { background: var(--white); }
  .mt-pills { padding: 16px 24px 20px; }
  .sep { height: 1px; background: #f0f0f4; margin: 0 24px 16px; }
  .cart-badge {
    position: absolute; top: -4px; right: -4px;
    width: 18px; height: 18px;
    background: var(--orange); border-radius: 50%;
    font-size: 10px; font-weight: 800; color: #fff;
    display: flex; align-items: center; justify-content: center;
    animation: pulse 1.5s infinite;
  }
  @keyframes pulse {
    0%,100% { transform: scale(1); }
    50%      { transform: scale(1.15); }
  }

  /* Ripple */
  .ripple {
    position: absolute; border-radius: 50%;
    background: rgba(244,98,42,.25);
    transform: scale(0);
    animation: rippleAnim .5s linear;
    pointer-events: none;
  }
  @keyframes rippleAnim {
    to { transform: scale(4); opacity: 0; }
  }
</style>
</head>
<body>