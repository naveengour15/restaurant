
<script>
// ── DATA ──────────────────────────────────────────
const PRODUCTS = [
  { id:1, name:'Apple',      emoji:'🍎', cal:55,  price:10.45, cat:'fruits',     img:'https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?w=200&q=80&auto=format' },
  { id:2, name:'Orange',     emoji:'🍊', cal:75,  price:14.75, cat:'fruits',     img:'https://images.unsplash.com/photo-1582979512210-99b6a53386f9?w=200&q=80&auto=format' },
  { id:3, name:'Strawberry', emoji:'🍓', cal:75,  price:12.75, cat:'fruits',     img:'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?w=200&q=80&auto=format' },
  { id:4, name:'Watermelon', emoji:'🍉', cal:75,  price:11.35, cat:'fruits',     img:'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=200&q=80&auto=format' },
  { id:5, name:'Dragon',     emoji:'🐉', cal:69,  price:45.35, cat:'fruits',     img:'https://images.unsplash.com/photo-1527325678964-54921661f888?w=200&q=80&auto=format' },
  { id:6, name:'Capsicum',   emoji:'🫑', cal:52,  price:22.68, cat:'vegetables', img:'https://images.unsplash.com/photo-1563565375-f3fdfdbefa83?w=200&q=80&auto=format' },
  { id:7, name:'Lemon',      emoji:'🍋', cal:75,  price:11.75, cat:'fruits',     img:'https://images.unsplash.com/photo-1589985270958-bf087b2cbabd?w=200&q=80&auto=format' },
  { id:8, name:'Tomato',     emoji:'🍅', cal:18,  price:8.50,  cat:'vegetables', img:'https://images.unsplash.com/photo-1558818498-28c1e002b655?w=200&q=80&auto=format' },
];

let cart = [
  { ...PRODUCTS[1], qty: 1 },
  { ...PRODUCTS[2], qty: 1 },
  { ...PRODUCTS[5], qty: 1 },
];

let currentDetailProduct = null;
let detailQty = 1;
let previousScreen = 'screen-home';

// ── NAVIGATION ────────────────────────────────────
function goTo(id) {
  const current = document.querySelector('.screen.active');
  if (current && current.id !== id) {
    previousScreen = current.id;
    current.classList.remove('active');
    current.classList.add('hidden-left');
  }
  const next = document.getElementById(id);
  next.classList.remove('hidden-right', 'hidden-left');
  next.classList.add('active');
  next.scrollTop = 0;

  if (id === 'screen-cart') renderCart();
  if (id === 'screen-orders') renderOrders();
  if (id === 'screen-home') renderHomeGrid();
  if (id === 'screen-fruits') renderFruitsGrid();
}

function goBack(id) {
  const current = document.querySelector('.screen.active');
  if (current) {
    current.classList.remove('active');
    current.classList.add('hidden-right');
  }
  const prev = document.getElementById(id);
  prev.classList.remove('hidden-left', 'hidden-right');
  prev.classList.add('active');
}

// ── RENDER PRODUCT CARD HTML ──────────────────────
function productCardHTML(p, onClick='') {
  return `
    <div class="product-card" onclick="${onClick || `openDetail(${p.id})`}">
      <div class="product-img-wrap">
        <img src="${p.img}" alt="${p.name}" onerror="this.style.fontSize='40px';this.textContent='${p.emoji}';this.style.border='none'">
      </div>
      <div class="product-name">${p.name}</div>
      <div class="product-cal">${p.cal} cal</div>
      <div class="product-footer">
        <div class="product-price">$${p.price.toFixed(2)}<span>/kg</span></div>
        <button class="add-btn" onclick="event.stopPropagation();addToCart(${p.id},this)">+</button>
      </div>
    </div>`;
}

function renderHomeGrid() {
  document.getElementById('home-grid').innerHTML =
    PRODUCTS.slice(0,6).map(p => productCardHTML(p)).join('');
}

function renderFruitsGrid() {
  const fruits = PRODUCTS.filter(p => p.cat === 'fruits');
  document.getElementById('fruits-grid').innerHTML =
    fruits.map(p => productCardHTML(p)).join('');
}

// ── FILTER / SEARCH ───────────────────────────────
let filterShowing = true;
function toggleFilter() {
  filterShowing = !filterShowing;
  document.getElementById('filter-panel').style.display = filterShowing ? 'block' : 'none';
  document.getElementById('search-results-wrap').style.display = filterShowing ? 'none' : 'block';
}

function runSearch(q) {
  if (!q.trim()) {
    document.getElementById('filter-panel').style.display = 'block';
    document.getElementById('search-results-wrap').style.display = 'none';
    filterShowing = true;
    return;
  }
  filterShowing = false;
  document.getElementById('filter-panel').style.display = 'none';
  document.getElementById('search-results-wrap').style.display = 'block';
  const results = PRODUCTS.filter(p => p.name.toLowerCase().includes(q.toLowerCase()));
  document.getElementById('search-results-grid').innerHTML =
    results.length ? results.map(p => productCardHTML(p)).join('') :
    `<div style="grid-column:span 2;text-align:center;color:var(--gray);padding:40px 0">No results found</div>`;
}

function applyFilter() {
  goBack('screen-home');
}
function resetFilter() {
  document.getElementById('price-min').value = 10;
  document.getElementById('price-max').value = 50;
  document.getElementById('price-min-label').textContent = '$10';
  document.getElementById('price-max-label').textContent = '$50';
}

// Range slider labels
document.addEventListener('DOMContentLoaded', () => {
  ['price-min','price-max'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('input', () => {
      document.getElementById(id+'-label').textContent = '$' + el.value;
    });
  });
});

// ── PILLS ─────────────────────────────────────────
function togglePill(el) {
  el.closest('.pills-row, div').querySelectorAll('.pill').forEach(p => {
    p.classList.remove('active'); p.classList.add('inactive');
  });
  el.classList.add('active'); el.classList.remove('inactive');
}

function filterCategory(el, cat) {
  togglePill(el);
  const grid = document.getElementById('home-grid');
  const items = cat === 'fruits' ? PRODUCTS.slice(0,6) : PRODUCTS.filter(p => p.cat === cat);
  grid.innerHTML = items.length ? items.map(p => productCardHTML(p)).join('')
    : `<div style="grid-column:span 2;text-align:center;color:var(--gray);padding:40px 0">Coming soon!</div>`;
}

// ── DETAIL ────────────────────────────────────────
function openDetail(id) {
  const p = PRODUCTS.find(x => x.id === id);
  if (!p) return;
  currentDetailProduct = p;
  detailQty = 1;

  document.getElementById('detail-img').src = p.img;
  document.getElementById('detail-name').textContent = p.name;
  document.getElementById('detail-qty').textContent = detailQty;
  document.getElementById('detail-price').innerHTML = `$${p.price.toFixed(2)}<span>/kg</span>`;

  // similar products
  const similar = PRODUCTS.filter(x => x.cat === p.cat && x.id !== p.id).slice(0,2);
  similar.forEach((s, i) => {
    const el = document.getElementById(`similar-${i+1}`);
    if (el) el.innerHTML = `
      <div class="product-img-wrap" style="height:70px">
        <img src="${s.img}" style="width:55px;height:55px" onerror="this.textContent='${s.emoji}'">
      </div>
      <div class="product-name" style="font-size:13px">${s.name}</div>
      <div class="product-price" style="font-size:13px">$${s.price.toFixed(2)}<span>/kg</span></div>`;
  });

  document.getElementById('detail-back-btn').onclick = () => goBack(previousScreen);
  goTo('screen-detail');
}

function changeDetailQty(d) {
  detailQty = Math.max(1, detailQty + d);
  document.getElementById('detail-qty').textContent = detailQty;
}

function addToCartFromDetail() {
  if (!currentDetailProduct) return;
  addToCart(currentDetailProduct.id, null, detailQty);
  showAddedFeedback();
}

function showAddedFeedback() {
  const btn = document.querySelector('.add-cart-btn');
  btn.textContent = '✓ Added!';
  btn.style.background = '#f5f5f7';
  setTimeout(() => {
    btn.textContent = 'Add to cart';
    btn.style.background = '';
  }, 1500);
}

// ── CART ──────────────────────────────────────────
function addToCart(id, btnEl, qty = 1) {
  const p = PRODUCTS.find(x => x.id === id);
  if (!p) return;
  const existing = cart.find(c => c.id === id);
  if (existing) existing.qty += qty;
  else cart.push({ ...p, qty });
  updateCartBadge();

  // ripple on button
  if (btnEl) {
    btnEl.style.transform = 'scale(.7)';
    setTimeout(() => btnEl.style.transform = '', 200);
  }
}

function updateCartBadge() {
  const total = cart.reduce((s, c) => s + c.qty, 0);
  document.getElementById('cart-badge').textContent = total;
}

function renderCart() {
  const list = document.getElementById('cart-items-list');
  if (!cart.length) {
    list.innerHTML = '<div style="text-align:center;padding:60px 24px;color:var(--gray);font-weight:600">Your cart is empty</div>';
    document.getElementById('cart-total-display').textContent = '$0.00';
    return;
  }
  list.innerHTML = cart.map((item, i) => `
    <div class="cart-item" id="cart-item-${i}" style="animation-delay:${i*.07}s">
      <img class="cart-item-img" src="${item.img}" onerror="this.textContent='${item.emoji}';this.style.fontSize='36px'">
      <div class="cart-item-info">
        <div class="cart-item-name">${item.name}</div>
        <div class="cart-item-cal">${item.cal} cal</div>
        <div class="cart-item-price">$${item.price.toFixed(2)}<span>/kg</span></div>
      </div>
      <div class="cart-qty-col">
        <button class="cart-qty-btn" onclick="changeCartQty(${i},1)">+</button>
        <div class="cart-qty-val">${String(item.qty).padStart(2,'0')}</div>
        <button class="cart-qty-btn" onclick="changeCartQty(${i},-1)">−</button>
      </div>
      <div class="delete-reveal">
        <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"><polyline points="3,6 5,6 21,6"/><path d="M19,6l-1,14H6L5,6"/><path d="M10,11v6"/><path d="M14,11v6"/><path d="M9,6V4h6v2"/></svg>
      </div>
    </div>`).join('');
  updateCartTotal();
}

function changeCartQty(i, d) {
  cart[i].qty = Math.max(0, cart[i].qty + d);
  if (cart[i].qty === 0) {
    const el = document.getElementById(`cart-item-${i}`);
    if (el) { el.style.transform='translateX(-100%)'; el.style.opacity='0'; el.style.transition='.3s'; }
    setTimeout(() => { cart.splice(i,1); renderCart(); updateCartBadge(); }, 300);
  } else {
    renderCart();
    updateCartBadge();
  }
}

function updateCartTotal() {
  const total = cart.reduce((s, c) => s + c.price * c.qty, 0);
  document.getElementById('cart-total-display').textContent = '$' + total.toFixed(2);
}

function checkout() {
  showSuccessModal();
}

function showSuccessModal() {
  const overlay = document.createElement('div');
  overlay.className = 'modal-overlay';
  const orderNum = Math.floor(Math.random()*9000000+1000000);
  const total = cart.reduce((s,c) => s+c.price*c.qty, 0).toFixed(2);
  overlay.innerHTML = `
    <div class="modal-card">
      <div class="confetti-dot" style="top:15%;left:20%;--tx:-40px;--ty:-60px;--r:45deg;animation-delay:.1s"></div>
      <div class="confetti-dot" style="top:20%;right:18%;--tx:50px;--ty:-50px;--r:-30deg;animation-delay:.2s;background:#ffd700;width:6px;height:6px;border-radius:2px"></div>
      <div class="confetti-dot" style="top:60%;right:12%;--tx:30px;--ty:40px;--r:60deg;animation-delay:.15s;background:#1a2340"></div>
      <div class="confetti-dot" style="top:65%;left:15%;--tx:-35px;--ty:50px;--r:-45deg;animation-delay:.25s;background:#ffd700;width:10px;height:10px;border-radius:3px"></div>
      <div class="success-icon-wrap">
        <svg width="56" height="56" fill="none" viewBox="0 0 24 24">
          <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z" fill="#1a2340"/>
          <polyline points="9,12 11,14 15,10" stroke="#fff" stroke-width="2.5" stroke-linecap="round" fill="none"/>
        </svg>
      </div>
      <div class="success-title">Order Successful</div>
      <div class="success-sub">Your order #${orderNum} is successfully placed.</div>
      <button class="track-btn" onclick="this.closest('.modal-overlay').remove(); goTo('screen-orders')">Track Order</button>
      <span class="go-back-link" onclick="this.closest('.modal-overlay').remove()">Go Back</span>
    </div>`;
  document.querySelector('.phone').appendChild(overlay);
  cart = [];
  updateCartBadge();
}

// ── ORDERS ────────────────────────────────────────
const ORDER_STATUSES = ['Delivered','Delivered','Pending','Processing'];
function renderOrders() {
  const list = document.getElementById('orders-list');
  const shuffled = [...PRODUCTS].sort(() => Math.random() - .5).slice(0,4);
  list.innerHTML = shuffled.map((p, i) => `
    <div class="order-item" style="animation-delay:${i*.08}s">
      <img src="${p.img}" onerror="this.textContent='${p.emoji}';this.style.fontSize='32px'">
      <div class="order-item-info">
        <div class="order-item-name">${p.name}</div>
        <div class="order-item-date">20 Sep 2023</div>
        <div class="order-item-price">$${p.price.toFixed(2)}/kg</div>
      </div>
      <div class="status-badge">${ORDER_STATUSES[i]}</div>
    </div>`).join('');
}

// ── INIT ──────────────────────────────────────────
renderHomeGrid();
updateCartBadge();

// Price range listeners
window.addEventListener('load', () => {
  const min = document.getElementById('price-min');
  const max = document.getElementById('price-max');
  if (min) min.addEventListener('input', () => {
    document.getElementById('price-min-label').textContent = '$' + min.value;
  });
  if (max) max.addEventListener('input', () => {
    document.getElementById('price-max-label').textContent = '$' + max.value;
  });
});
</script>
</body>
</html>
