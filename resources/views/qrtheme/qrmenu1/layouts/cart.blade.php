
    <script src="{{ asset('qrmenu/js/jquery.min.js') }}"></script>
<script>
const cartQtyUpdateUrl = "{{ route('cart.qty-update') }}";
const cartDeleteUrl = "{{ route('cart.item.delete') }}";
const cartAddUrl = "{{ route('cart.item.add') }}";
let sendToKitchenUrl = "{{ route('send.to.kitchen') }}";

const removeAddonUrl = "{{ route('cart.remove.addon') }}";

let selectedAddons = {};
const addonUpdateUrl = "{{ route('cart.addon.update') }}";




function getCartMeta(){
    const cartBox = document.querySelector('.home01-cart-box');
    return {
        tableId: cartBox ? cartBox.dataset.table : '',
        tenantId: cartBox ? cartBox.dataset.tenant : ''
    };
}

/* =========================
   QTY UPDATE
========================= */
$(document).on('click', '.increase, .decrease', function(){

    let btn = $(this);
    let type = btn.hasClass('increase') ? 'increase' : 'decrease';
    let row = btn.closest('.cart-item');
    let itemId = btn.data('id');
    let variantId = btn.data('variant-id') || null;

    let currentQty = parseInt(row.find('.countNum').text());

    // Prevent decreasing below 1
    if(type === 'decrease' && currentQty <= 1){
        return; // do nothing
    }
    

  

    const meta = getCartMeta(); // tenant_id, table_id

    fetch(cartQtyUpdateUrl,{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-Requested-With':'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            item_id: itemId,
            type: type,
            variant_id: variantId,
            tenant_id: meta.tenantId,
            table_id: meta.tableId,
            qrmenu: 1
        })
    })
    .then(res => res.json())
    .then(res => {
        if(res.status){
            row.find('.countNum').text(res.qty);
            row.find('.itemTotal').text(res.itemTotal);

            // Disable decrease button if qty = 1
            // row.find('.decrease').prop('disabled', res.qty <= 1);

            let qty = res.qty ?? 0;

            row.find('.decrease').prop('disabled', qty <= 1);

            // ✅ MESSAGE LOGIC
            if (type === 'increase') {
                
                if (qty <= 1) {
                    // first time add
                    showCartToast("Item added to cart 🛒");
                } else {
                    // increase
                    showCartToast("Item quantity updated");
                }

            } else {

                if (qty <= 0) {
                    // removed
                    showCartToast("Item removed from cart");
                } else {
                    // decrease
                    showCartToast("Item quantity updated");
                }

            }

            $('#cartTotalPrice').text('₹ '+res.cartTotal);
            $('#cartTotalQty').text('Total ('+res.cartQty+' items)');
            loadCartQtyOnly();
        }
    })
    .catch(err => console.error(err));
});


/* =========================
   DELETE ITEM
========================= */
$(document).on('click','.remove-item',function(){

    console.log('remove item clicked');

    let btn = $(this);
    let itemId = btn.data('id');
    let row = btn.closest('.cart-item');

    const meta = getCartMeta();

    fetch(cartDeleteUrl,{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-Requested-With':'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            item_id:itemId,
            tenant_id:meta.tenantId,
            table_id:meta.tableId,
            qrmenu:1
        })
    })
    .then(res => {
        if(!res.ok){
            throw new Error("Server error: " + res.status);
        }
        return res.json();
    })
    .then(res => {

        if(res.status){

           

        
            // 🔥 remove addons (next siblings)
            let next = row.next();

            while(next.length && (next.hasClass('addon-row') || next.text().trim() === 'Addons')){
                let temp = next.next();
                next.remove();
                next = temp;
            }
            row.remove();
            showCartToast("Item removed from cart");
            

            $('#cartTotalPrice').text('₹ '+res.cartTotal);
            $('#cartTotalQty').text('Total ('+res.cartQty+' items)');
            loadCartQtyOnly();

            if(res.cartQty == 0){
                // ✅ Cart empty text
                $('#cartItems').html('<p style="text-align:center;">Cart Empty</p>');

                // 🔥 HIDE PRICE BOX
                $('.home01-price-box').hide();

                // 🔥 HIDE ORDER BUTTON
                $('.home01-checkout-btn').hide();

                
            }

        }

    })
    .catch(err => console.error(err));

});


/* =========================
   add ITEM
========================= */


$(document).on('click','.add-btn-varient',function(){

    let btn = $(this);
    let itemId = btn.data('id');
    let variantId = btn.data('variant-id');
    let box = btn.closest('.add-section');

    const meta = getCartMeta();

    fetch(cartAddUrl,{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-Requested-With':'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            item_id:itemId,
            variation_id:variantId,
            tenant_id:meta.tenantId,
            table_id:meta.tableId,
            qrmenu:1
        })
    })
    .then(res => res.json())
    .then(res => {

        if(res.status){

            btn.hide();
            box.find('.counter').show();

            $('#cartTotalPrice').text('₹ '+res.cartTotal);
            $('#cartTotalQty').text('Total ('+res.cartQty+' items)');

        }

    })
    .catch(err => console.error(err));

});
</script>




{{-- <script>
    $(document).ready(function() {

        const variantOverlay = $("#itemVariantOverlay");
        const variantItemName = $("#variantItemName");
        const variantList = $("#variantList");

        $(document).on('click', '.openItemVariant', function() {
            const itemId = $(this).data('id');
            const itemName = $(this).data('name');
            const itemimg = $(this).data('itemimg');
            const tenantId = $(this).data('tenant') || "{{ request('tenant_id') }}";
            const tableId  = $(this).data('table')  || "{{ request('table_id') }}";

            variantItemName.text(itemName);
            variantList.html('<p style="text-align:center;">Loading variants...</p>');

            // 🔴 CLOSE CART (same as cartClose logic)
            const cartSidebar = document.getElementById('cartSidebar');
            
            if(cartSidebar){
                cartSidebar.classList.remove('active');
            }

             // ✅ CLOSE BILL SECTION
        const billSection = document.getElementById('billSection');
        if(billSection){
            billSection.classList.remove('active');
        }

        // ✅ OPEN VARIANT POPUP
        variantOverlay.addClass("filter-overlay-active");

            $.ajax({
                url: `/item-variants/${itemId}`,
                type: 'GET',
                data: { tenant_id: tenantId, table_no: tableId, qrmenu: 1 },
                success: function(res){
                    const variants = res.variants;
                    const variantQty = res.variantQty || {};

                    if(variants.length === 0){
                        variantList.html('<p style="text-align:center;">No variants available</p>');
                        return;
                    }

                    let html = '';
                    const addons = res.addons || [];
                    variants.forEach(v => {
                        const qty = variantQty[v.id] || 0;
                        html += `
                        <div class="variant-item">
                            <div class="variant-left">
                                
                                <img src="${itemimg ? itemimg : '/adminAssests/imgfood/food-1.png'}" alt="${v.name}">
                                <div class="item-text">
                                    <h4>${v.name}</h4>
                                    <span>₹ ${v.price}</span>
                                </div>
                            </div>
                            <div class="variant-right">
                                <button class="decrease" data-id="${itemId}" data-variant-id="${v.id}" >-</button>
                                <span class="qty" id="qty-${v.id}">${qty}</span>
                                <button class="increase" data-id="${itemId}" data-variant-id="${v.id}">+</button>
                            </div>
                        </div>
                        
                         ${getAddonHtml(addons, v.id, itemId)}
                        
                        `;
                    });

                    variantList.html(html);
                },
                error: function(){
                    variantList.html('<p style="text-align:center;">Error fetching variants</p>');
                }
            });

            variantOverlay.addClass("filter-overlay-active");
        });

        $(document).on('click', '#closeItemVariant', function() {
            variantOverlay.removeClass("filter-overlay-active");
        });
        
        $(document).on('click', '.popclosb', function() {
            variantOverlay.removeClass("filter-overlay-active");
        });
        

        // Quantity buttons
       $(document).on('click', '.increase', function() {

            const id = $(this).data('variant-id');
            let qtyEl = $(`#qty-${id}`);
            let qty = parseInt(qtyEl.text()) + 1;

            qtyEl.text(qty);

            // ✅ show addons
            if(qty > 0){
                $(`#addon-box-${id}`).show();
            }
        });


        $(document).on('click', '.decrease', function() {

            const id = $(this).data('variant-id');
            let qtyEl = $(`#qty-${id}`);
            let qty = parseInt(qtyEl.text());

            if (qty > 0) qty--;

            qtyEl.text(qty);

            if (qty === 0) {

                // ✅ hide addons
                $(`#addon-box-${id}`).hide();

                // ✅ reset UI qty (sab addons 0)
                $(`#addon-box-${id}`).find('[id^="addon-qty-"]').text(0);

                // ✅ reset JS data
                if(selectedAddons[id]){
                    delete selectedAddons[id];
                }

                console.log('Addon reset for variant:', id);
            }
        });

    });




    
</script> --}}
  {{-- /* =========================
   SEND TO KITCHEN
========================= */ --}}
<script>

$(document).on('click', '.sendToKitchen', function(){

    let btn = $(this);

    // Simple loading text
    btn.prop('disabled', true).text('Sending...');

    const meta = getCartMeta();

    fetch(sendToKitchenUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            tenant_id: meta.tenantId,
            table_id: meta.tableId,
            qrmenu: 1
        })
    })
    .then(res => res.json())
    .then(res => {

        if(res.status){

            // Direct UI update
            $('#cartItems').html('<p style="text-align:center;">Cart Empty</p>');
            $('#cartTotalPrice').text('₹ 0.00');
            $('#cartTotalQty').text('Total (0 items)');

            // Cart count reset
           loadSendCard(); 

           loadCartQtyOnly();
           showCartToast("Order sent to kitchen 👨‍🍳");
          
            $('.home01-cart-sidebar').removeClass('active');
            // Button back to normal
            btn.prop('disabled', false).text('Order Now');

        }else{
            btn.prop('disabled', false).text('Order Now');
        }

    })
    .catch(err => {
        console.error(err);
        btn.prop('disabled', false).text('Order Now');
    });

});

</script>



<script>
$(document).ready(function() {

    // 🔥 delegated click handler for dynamically added elements
    $(document).on('click', '.orderviewbtn', function(e) {
        e.preventDefault(); // prevent default link behavior

        // const tableId = $(this).data('table');
        // const tenantId = $(this).data('tenant');
          const tenantId = "{{ request('tenant_id') }}";
        const tableId  = "{{ request('table_id') }}";
        const qrmenu = true;

        const billContainer = $('#billContainer');

        $.ajax({
            url: `/bill/ajax`,
            method: 'GET',
            data: {
                tenant_id: tenantId,
                table_no: tableId,
                qrmenu: qrmenu
            },
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(html) {
                billContainer.html(html);

                const billSection = $('#billSection');
                if(billSection.length){
                    setTimeout(() => {
                        billSection.addClass('active');
                    }, 50);
                }
            },
            error: function(err){
                console.error('Bill load error:', err);
            }
        });
    });

});


// ✅ CLOSE BILL (event delegation)
document.addEventListener('click', function(e){
    if(e.target.closest('.billCloseBtn')){
        const billSection = document.getElementById('billSection');
        if(billSection){
            billSection.classList.remove('active');
        }
    }
});

</script>
<script>
    function loadSendCard() {
        const tenantId = "{{ request('tenant_id') }}";
        const tableId  = "{{ request('table_id') }}";
        const qrmenu   = true;

        fetch(`/send-card/ajax?tenant_id=${tenantId}&table_no=${tableId}&qrmenu=${qrmenu}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            const container = document.getElementById('sendCardWrapper');

            // Agar server se html empty aaye ya 0 items ka response ho
            if (html.trim() === '' || html.includes('0 items')) {
                container.style.display = 'none'; // div hide kar do
                container.innerHTML = '';
            } else {
                container.innerHTML = html;
                container.style.display = 'block'; // div show kar do
            }

        })
        .catch(err => console.error('SendCard load error:', err));
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadSendCard(); // auto load
    });
</script>

<script>
    // function getAddonHtml(addons, variantId, itemId) {

    //     if (!addons || addons.length === 0) return '';

    //     // 🔥 check: koi bhi addon qty > 0 hai kya
    //     let hasActiveAddon = false;

    //     let html = `<div class="addon-box" id="addon-box-${variantId}" style="display:none;">`;

    //     html += `<h5 style="margin:5px 0;">Addons</h5>`;

    //     addons.forEach(a => {

    //         let qty = a.qty || 0; // ✅ controller se aa raha

    //         if(qty > 0){
    //             hasActiveAddon = true;
    //         }

    //         html += `
    //         <div class="variant-item">
    //             <div class="variant-left">
    //                   +
    //                 <div class="item-text">
    //                     <h4>${a.name}</h4>
    //                     <span>₹ ${a.offer_price > 0 ? a.offer_price : a.price}</span>
    //                 </div>
    //             </div>
    //             <div class="variant-right">
    //                 <button class="addon-decrease" 
    //                     data-id="${a.id}" 
    //                     data-item="${itemId}"
    //                     data-variant="${variantId}">
    //                     -
    //                 </button>

    //                 <span id="addon-qty-${variantId}-${a.id}">${qty}</span>

    //                 <button class="addon-increase" 
    //                     data-id="${a.id}" 
    //                     data-item="${itemId}"
    //                     data-variant="${variantId}"
    //                     data-name="${a.name}"
    //                     data-price="${a.price}"
    //                     data-offer="${a.offer_price}">
    //                     +
    //                 </button>
    //             </div>
    //         </div>`;
    //     });

    //     html += `</div>`;

    //     // 🔥 AUTO SHOW (main logic)
    //     setTimeout(() => {
    //         if(hasActiveAddon){
    //             $(`#addon-box-${variantId}`).show();
    //         }
    //     }, 50);

    //     return html;
    // }
</script>
<script>
    $(document).on('click', '.addon-increase, .addon-decrease', function(){

        

        let btn = $(this);
        let type = btn.hasClass('addon-increase') ? 'increase' : 'decrease';

        const id       = btn.data('id');
        const variant  = btn.data('variant');
        const itemId   = btn.data('item');

        const name  = btn.data('name') || '';
        const price = parseFloat(btn.data('price')) || 0;   // ✅ FIX
        const offer = parseFloat(btn.data('offer')) || 0;   // ✅ FIX

        let qtyEl = $(`#addon-qty-${variant}-${id}`);
        let qty   = parseInt(qtyEl.text()) || 0;
        
        console.log('qty=',qty);
        console.log('variant=', variant);
        console.log('id=', id);
        console.log('selector=', `#addon-qty-${variant}-${id}`);
        
        if(type === 'increase'){
            qty++;
        } else {
            
            if(qty > 0) qty--;
        }
         console.log('qty1=',qty);
        qtyEl.text(qty);

        if(!selectedAddons[variant]){
            selectedAddons[variant] = [];
        }

        let existing = selectedAddons[variant].find(a => a.id === id);

        if(existing){
            if(qty === 0){
                selectedAddons[variant] = selectedAddons[variant].filter(a => a.id !== id);
            } else {
                existing.qty = qty;
            }
        } else {
            if(qty > 0){
                selectedAddons[variant].push({
                    id: id,
                    qty: qty,
                    name: name,
                    price: price,
                    offer_price: offer
                });
            }
        }

        if(selectedAddons[variant].length === 0){
            delete selectedAddons[variant];
        }

        console.log(selectedAddons);

        // ✅ BACKEND CALL
        const meta = getCartMeta();
          const tenantId = "{{ request('tenant_id') }}";
        const tableId  = "{{ request('table_id') }}";

        fetch(addonUpdateUrl,{
            method:'POST',
            headers:{
                'Content-Type':'application/json',
                'X-Requested-With':'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                item_id: itemId,
                variant_id: variant,
                addons: selectedAddons[variant] ? selectedAddons[variant] : [], // ✅ FIX
                tenant_id: tenantId,
                table_id: tableId,
                qrmenu: true,
            })
        })
        .then(res => res.json())
        .then(res => {
            if(res.status){
                console.log('✅ Addon updated in DB');
                $('#cartTotalPrice').text('₹ '+res.cartTotal);
                $('#cartTotalQty').text('Total ('+res.cartQty+' items)');

                loadCartQtyOnly();
            }
        })
        .catch(err => console.error(err));

    });
</script>

<script>
    $(document).on('click', '.addon-increase-cart, .addon-decrease-cart', function(){

        

        let btn = $(this);
        // let type = btn.hasClass('addon-increase-cart') ? 'increase-cart' : 'decrease-cart';
        let type = btn.hasClass('addon-increase-cart') ? 'increase-cart' : (btn.hasClass('addon-decrease-cart') ? 'decrease-cart' : 'unknown');

        const id       = btn.data('id');
        const variant  = btn.data('variant');
        const itemId   = btn.data('item');

        const name  = btn.data('name') || '';
        const price = parseFloat(btn.data('price')) || 0;   // ✅ FIX
        const offer = parseFloat(btn.data('offer')) || 0;   // ✅ FIX

        let qtyEl = $(`#addon-qty-cart-${variant}-${id}`);
        let qty   = parseInt(qtyEl.text()) || 0;
        
        console.log('qty=',qty);
        console.log('variant=', variant);
        console.log('id=', id);
        console.log('selector=', `#addon-qty-cart-${variant}-${id}`);
        
        

        if(type === 'increase-cart'){
            console.log('➕ increase condition');
            qty++;

        } 
        else if(type === 'decrease-cart'){
            console.log('➖ decrease condition');

            if(qty <= 1){
                console.log('❌ Cannot go below 1');
                return false;
            }

            qty--; // ✅ IMPORTANT

        } 
        else {
            console.log('⚠️ unknown condition');

            // fallback (optional)
            if(qty > 1){
                qty--;
            }
        }
         console.log('qty1=',qty);
        qtyEl.text(qty);

        if(!selectedAddons[variant]){
            selectedAddons[variant] = [];
        }

        let existing = selectedAddons[variant].find(a => a.id === id);

        if(existing){
            if(qty === 0){
                selectedAddons[variant] = selectedAddons[variant].filter(a => a.id !== id);
            } else {
                existing.qty = qty;
            }
        } else {
            if(qty > 0){
                selectedAddons[variant].push({
                    id: id,
                    qty: qty,
                    name: name,
                    price: price,
                    offer_price: offer
                });
            }
        }

        if(selectedAddons[variant].length === 0){
            delete selectedAddons[variant];
        }

        console.log(selectedAddons);

        // ✅ BACKEND CALL
        const meta = getCartMeta();

        fetch(addonUpdateUrl,{
            method:'POST',
            headers:{
                'Content-Type':'application/json',
                'X-Requested-With':'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                item_id: itemId,
                variant_id: variant,
                addons: selectedAddons[variant] ? selectedAddons[variant] : [], // ✅ FIX
                tenant_id: meta.tenantId,
                table_id: meta.tableId,
                qrmenu: true,
            })
        })
        .then(res => res.json())
        .then(res => {
            if(res.status){
                console.log('✅ Addon updated in DB');
                $('#cartTotalPrice').text('₹ '+res.cartTotal);
                $('#cartTotalQty').text('Total ('+res.cartQty+' items)');

                loadCartQtyOnly();
            }
        })
        .catch(err => console.error(err));

    });
</script>

<script>
function loadCartQtyOnly() {
   

    const cartIcon = document.querySelector('.home01-cart-box');

    if(!cartIcon) return;

    const tableId  = cartIcon.dataset.table;
    const tenantId = cartIcon.dataset.tenant;
    const qrmenu = true;

    fetch(`/cart/qty?tenant_id=${tenantId}&table_no=${tableId}&qrmenu=${qrmenu}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
  
        const badge = document.getElementById('cartQtyBadge');

        if (!badge) return;

        const qty = data.cartQty ?? 0;

       if (qty > 0) {
            badge.innerText = qty;
            badge.style.display = 'inline-flex';
            badge.style.alignItems = 'center';
            badge.style.justifyContent = 'center';
        } else {
            badge.innerText = '';
            badge.style.display = 'none';
        }

    })
    
    .catch(err => console.error('Cart qty error:', err));
}
</script>
<script>
let cartToastTimer;

function showCartToast(message = "Cart updated successfully") {

    const toast = document.getElementById('cartToast');
    const msg   = document.getElementById('cartToastMsg');

    if (!toast || !msg) return;

    msg.innerText = message;

    // show
    toast.classList.add('show');

    // clear old timer
    if (cartToastTimer) {
        clearTimeout(cartToastTimer);
    }

    // auto hide after 5 sec
    cartToastTimer = setTimeout(() => {
        closeCartToast();
    }, 2000);
}

function closeCartToast() {
    const toast = document.getElementById('cartToast');
    if (toast) {
        toast.classList.remove('show');
    }
}
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        loadCartQtyOnly();
    });
</script>

{{-- **************bill show script *********** --}}

<script>
    
    // $(document).ready(function(){

        
    //     $(document).on('click', '.billCloseBtn, .sidebar-overlay', function(){
    //         $('#billSection').removeClass('active');
    //         $('.sidebar-overlay').remove();
    //     });

    //     // OPEN MODAL
    //     $(document).on('click', '.generateBillBtn', function(){

    //         let itemsHtml = '';
    //          let cartId = $('#cart_id_hidden').val(); 

    //         $('#billSection .billorderpay_item').each(function(){

    //             let name = $(this).find('.billorderpay_item_text h4').text();
    //             let qtyPrice = $(this).find('.pricebill').text();
    //             let amount = $(this).find('.amountbx').text();
                

    //             itemsHtml += `
    //                 <div class="invoice-item">
    //                     <div class="invoice-item-name">${name}<br><small>${qtyPrice}</small></div>
    //                     <div>${amount}</div>
    //                 </div>
    //             `;
    //         });

    //         let subtotal = $('#billSection .price-row').first().find('span:last').text();
    //         let total = $('#billSection .price-row.total span:last').text();

    //         let invoiceHtml = `
    //             <div class="invoice-header">
    //                 <h2>Your Restaurant</h2>
    //                 <p>Table Bill Receipt</p>
    //             </div>

    //             ${itemsHtml}

    //             <div class="invoice-summary">
    //                 <div class="invoice-row">
    //                     <span>Subtotal</span>
    //                     <span>${subtotal}</span>
    //                 </div>

    //                 <div class="invoice-total">
    //                     <span>Total </span>
    //                     <span>${total}</span>
    //                 </div>
    //             </div>
    //             <!-- ✅ BUTTON -->
    //             <div style="display:flex; justify-content:flex-end; margin-top:15px;">
    //                 <button class="printBillBtn"
    //                    data-cart="${cartId}"
    //                     style="padding:8px 15px; background:#fc6100; color:#fff; border:none; border-radius:30px;">
    //                     Download
    //                 </button>
    //             </div>
    //         `;

    //         $('#billModalContent').html(invoiceHtml);
    //         $('#billModal').addClass('active');


    //         showCartToast("Bill generated 🧾");
    //     });

    //     // CLOSE MODAL
    //     $(document).on('click', '#closeBillModal', function(){
    //         $('#billModal').removeClass('active');
    //     });

    //     $(document).on('click', '#billModal', function(e){
    //         if($(e.target).is('#billModal')){
    //             $('#billModal').removeClass('active');
    //         }
    //     });

    // });
</script>

    <script>
    $(document).ready(function() {

        const variantOverlay = $("#itemVariantOverlay");
        const variantItemName = $("#variantItemName");
        const variantList = $("#variantList");

        $(document).on('click', '.openItemVariant', function() {

            const itemId = $(this).data('id');
            const itemName = $(this).data('name');
            const itemimg = $(this).data('itemimg');
            const tenantId = $(this).data('tenant') || "{{ request('tenant_id') }}";
            const tableId  = $(this).data('table')  || "{{ request('table_id') }}";

            variantItemName.text(itemName);
            variantList.html('<p style="text-align:center;">Loading variants...</p>');

            // CLOSE CART
            const cartSidebar = document.getElementById('cartSidebar');
            if(cartSidebar){
                cartSidebar.classList.remove('active');
            }

            // CLOSE BILL
            const billSection = document.getElementById('billSection');
            if(billSection){
                billSection.classList.remove('active');
            }

            // OPEN POPUP
            variantOverlay.addClass("filter-overlay-active");

            $.ajax({
                url: `/item-variants/${itemId}`,
                type: 'GET',
                data: { tenant_id: tenantId, table_no: tableId, qrmenu: true },

                success: function(res){

                    const variants = res.variants || [];

                    if(variants.length === 0){
                        variantList.html('<p style="text-align:center;">No variants available</p>');
                        return;
                    }

                    let html = '';

                    variants.forEach(v => {

                        const qty = v.qty || 0;
                        const addons = v.addons || [];

                        html += `
                        <div class="variant-item">
                            <div class="variant-left">
                                <img src="${itemimg ? itemimg : '/adminAssests/imgfood/food-1.png'}" alt="${v.name}">
                                <div class="item-text">
                                    <h4>${v.name}</h4>
                                    <span>₹ ${v.offer_price > 0 ? v.offer_price : v.price}</span>
                                </div>
                            </div>

                            <div class="variant-right">
                                <button class="decrease" data-id="${itemId}" data-variant-id="${v.id}">-</button>
                                <span class="qty" id="qty-${v.id}">${qty}</span>
                                <button class="increase" data-id="${itemId}" data-variant-id="${v.id}">+</button>
                            </div>
                        </div>

                        ${getAddonHtml(addons, v.id, itemId, qty)}
                        `;
                    });

                    variantList.html(html);
                },

                error: function(){
                    variantList.html('<p style="text-align:center;">Error fetching variants</p>');
                }
            });

        });

        // CLOSE
        $(document).on('click', '#closeItemVariant, .popclosb', function() {
            variantOverlay.removeClass("filter-overlay-active");
        });

        // VARIANT +
        $(document).on('click', '.increase', function() {

            const id = $(this).data('variant-id');
            let qtyEl = $(`#qty-${id}`);
            let qty = parseInt(qtyEl.text()) || 0;

            qty++;
            qtyEl.text(qty);

            // show addons
            if(qty > 0){
                $(`#addon-box-${id}`).show();
            }
        });

        // VARIANT -
        $(document).on('click', '.decrease', function() {

            const id = $(this).data('variant-id');
            let qtyEl = $(`#qty-${id}`);
            let qty = parseInt(qtyEl.text()) || 0;

            if (qty > 0) qty--;

            qtyEl.text(qty);

            if (qty === 0) {

                // hide addons
                $(`#addon-box-${id}`).hide();

                // reset addon UI
                $(`#addon-box-${id}`).find('[id^="addon-qty-"]').text(0);

                if(typeof selectedAddons !== 'undefined' && selectedAddons[id]){
                    delete selectedAddons[id];
                }

                console.log('Addon reset for variant:', id);
            }
        });

    });


    // ✅ ADDON HTML FUNCTION (MAIN FIX)
    function getAddonHtml(addons, variantId, itemId, variantQty){

        if (!addons || addons.length === 0) return '';

        // 👉 check: cart me koi addon selected hai kya
        let hasAddon = addons.some(a => (a.addon_qty || 0) > 0);

        // 👉 show condition
        let show = hasAddon || variantQty > 0;

        let html = `<div class="addon-box" id="addon-box-${variantId}" style="display:${show ? 'block' : 'none'};">`;

        html += `<h5 style="margin:5px 0;">Addons</h5>`;

        addons.forEach(a => {

            let qty = a.addon_qty || 0;

            html += `
            <div class="variant-item">
                <div class="variant-left">
                    +
                    <div class="item-text">
                        <h4>${a.name}</h4>
                        <span>₹ ${a.offer_price > 0 ? a.offer_price : a.price}</span>
                    </div>
                </div>

                <div class="variant-right">
                    <button class="addon-decrease"
                        data-id="${a.id}" 
                        data-item="${itemId}"
                        data-variant="${variantId}">
                        -
                    </button>

                    <span id="addon-qty-${variantId}-${a.id}">${a.qty}</span>

                    <button class="addon-increase"
                        data-id="${a.id}" 
                        data-item="${itemId}"
                        data-variant="${variantId}"
                        data-name="${a.name}"
                        data-price="${a.price}"
                        data-offer="${a.offer_price}">
                        +
                    </button>
                </div>
            </div>`;
        });

        html += `</div>`;

        return html;
    }
</script>

<script>
    $(document).on('click','.remove-addon-cart',function(){

        let btn = $(this);

        let addonId = btn.data('id');
        let itemId  = btn.data('item');
        let variant = btn.data('variant');

        let row = btn.closest('.addon-item');

        const meta = getCartMeta();

        fetch(removeAddonUrl,{
            method:'POST',
            headers:{
                'Content-Type':'application/json',
                'X-Requested-With':'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                addon_id: addonId,
                item_id: itemId,
                variant_id: variant,
                tenant_id: meta.tenantId,
                table_id: meta.tableId,
                qrmenu:true
            })
        })
        .then(res => res.json())
        .then(res => {

            if(res.status){

                // ✅ REMOVE ADDON ROW UI
                row.remove();

                // ✅ UPDATE TOTAL
                $('#cartTotalPrice').text('₹ '+res.cartTotal);
                $('#cartTotalQty').text('Total ('+res.cartQty+' items)');

                // ✅ CHECK: agar koi addon bacha nahi → label bhi hata
                let parent = $('#cartItems');

                if(parent.find('.addon-item').length === 0){
                    parent.find('div:contains("Addons")').remove();
                }

                loadCartQtyOnly();
            }

        })
        .catch(err => console.error(err));

    });
</script>
{{-- <script>
    let lastNotificationId = 0;
    let pollingInterval = null;
    let soundAllowed = false;

    // ✅ enable sound after user interaction
    document.addEventListener('click', () => {
        soundAllowed = true;
    });

    // 🔥 meta getter
    function getMetaData(){
        return {
            receiver_type : "user",
            tenantId : "{{ request('tenant_id') }}",
            tableId  : "{{ request('table_id') }}",
            qrmenu   : true  // ✅ FIX (true ❌ → 1 ✅)
        };
    }

    // 🔊 sound function (safe)
    function playNotificationSound(){
        if(!soundAllowed) return;

        let audio = new Audio("{{ asset('sound/bell.wav') }}");
        audio.currentTime = 0;
        audio.play().catch(e => console.log('Sound blocked:', e));
    }

    // 🚀 start polling ONLY when needed
    function startNotificationListener(){

        if(pollingInterval) return;

        const meta = getMetaData();

        // ❌ validation
        if(!meta.tenantId || !meta.tableId || !meta.qrmenu){
            console.log('❌ Missing required params');
            return;
        }

        pollingInterval = setInterval(() => {

            fetch(`/notification/check?tenant_id=${meta.tenantId}&table_id=${meta.tableId}&receiver_type=${meta.receiver_type}&qrmenu=${meta.qrmenu}&last_id=${lastNotificationId}`)
            .then(res => res.json())
            .then(res => {

                console.log('API Response:', res); // 🔍 debug

                if(res.status && res.data){

                    console.log('🔥 New Notification', res.data);

                    lastNotificationId = res.data.id;

                    // 🔔 sound
                    playNotificationSound();

                    // UI update
                    if(typeof loadNotifications === 'function'){
                        loadNotifications();
                    }

                    // ❌ stop polling
                    stopNotificationListener();
                }

            })
            .catch(err => console.error(err));

        }, 2000);
    }

    // 🛑 stop polling
    function stopNotificationListener(){
        if(pollingInterval){
            clearInterval(pollingInterval);
            pollingInterval = null;
        }
    }
</script> --}}
<script>
    const printCartUrl = "{{ url('/cart-print') }}";
</script>

<script>
$(document).on('click', '.printBillBtn', function(){

    let cartId = $(this).data('cart');

    // $('#reviewModal').addClass('active');
    loadReviewQuestions(cartId);
     $('#billModal').removeClass('active');

    // ✅ URL se tenant + table uthao
    let urlParams = new URLSearchParams(window.location.search);
    let tenantId = urlParams.get('tenant_id');
    let tableId  = urlParams.get('table_id');

    if(!cartId){
        alert('Cart ID missing ❌');
        console.log('Cart ID:', cartId);
        return;
    }

    if(!tenantId || !tableId){
        alert('Tenant/Table missing ❌');
        return;
    }

    console.log('Cart ID:', cartId);
    console.log('Tenant:', tenantId, 'Table:', tableId);

    // ✅ FINAL URL (ALL DATA 🔥)
    let finalUrl = printCartUrl + '/' + cartId +
        '?tenant_id=' + tenantId +
        '&table_no=' + tableId +
        '&qrmenu=true';

    console.log('Final URL:', finalUrl);

    window.open(finalUrl, '_blank');
});
</script>

{{-- ********customer model script start************ --}}
<script>
    $(document).on('click', '#customerInformation', function(){

        let customerId = $('#customer_id_hidden').val();

        // 🔥 agar already customer hai → direct bill
        if(customerId && customerId != ''){
            generateBillModal();
            return;
        }

        // ❌ warna modal open
        $('#customerModal').addClass('active');
    });

    $(document).on('click', '.closeCustomerModal', function(){
        $('#customerModal').removeClass('active');
        //  generateBillModal();
    });

    $(document).on('click', '.skipCustomer', function(){

        $('#customerModal').removeClass('active');

        // 👉 trigger bill generate
        //  generateBillModal();
    });

   

    const saveCustomerUrl = "{{ route('save.customer') }}";

    $(document).on('click', '.submitCustomer', function(){

        let name   = $('#customerName').val().trim();
        let mobile = $('#customerMobile').val().trim();
        let cartId = $('#cart_id_hidden').val(); 

        // ❗ Empty check
        if(name === '' || mobile === ''){
            showCartToast("Enter Name & Mobile ❗");
            return;
        }

        // 🔥 10 digit validation (yahi lagana hai ✅)
        if(!/^[0-9]{10}$/.test(mobile)){
            showCartToast("Enter valid 10 digit mobile ❗");
            return;
        }

        const meta = getCartMeta(); // tenant_id, table_id

        fetch(saveCustomerUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                name: name,
                mobile: mobile,
                cart_id: cartId,
                tenant_id: meta.tenantId,
                table_id: meta.tableId,
                qrmenu: 1
            })
        })
        .then(res => res.json())
        .then(res => {
            if(res.status){

                showCartToast("Customer details saved ✅");

                // 🔥 IMPORTANT: customer_id save karo
                $('#customer_id_hidden').val(res.customer_id);

                // modal close
                $('#customerModal').removeClass('active');


                // 👉 generate bill
                generateBillModal();

            } else {
                showCartToast("Something went wrong ❌");
            }
        })
        .catch(err => {
            console.error(err);
            showCartToast("Server error ❌");
        });

    });



    //   ****firebase start************
    // $(document).on('click', '.submitCustomer', function(){

    //     let name   = $('#customerName').val().trim();
    //     let mobile = $('#customerMobile').val().trim();
    //     let cartId = $('#cart_id_hidden').val(); 

    //     if(name === '' || mobile === ''){
    //         showCartToast("Enter Name & Mobile ❗");
    //         return;
    //     }

    //     if(!/^[0-9]{10}$/.test(mobile)){
    //         showCartToast("Enter valid 10 digit mobile ❗");
    //         return;
    //     }

    //     // 🔥 IMPORTANT CHECK
    //     if(!window.firebaseToken){
    //         showCartToast("Please wait... notification loading 🔔");
    //         return;
    //     }

    //     const meta = getCartMeta();

    //     fetch(saveCustomerUrl, {
    //         method: 'POST',
    //         credentials: 'same-origin',
    //         headers: {
    //             'Content-Type': 'application/json',
    //             'X-Requested-With': 'XMLHttpRequest',
    //             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    //         },
    //         body: JSON.stringify({
    //             name: name,
    //             mobile: mobile,
    //             cart_id: cartId,
    //             tenant_id: meta.tenantId,
    //             table_id: meta.tableId,
    //             qrmenu: 1,
    //             fcm_token: window.firebaseToken // ✅ yaha bhejna hai
    //         })
    //     })
    //     .then(res => res.json())
    //     .then(res => {
    //         if(res.status){

    //             showCartToast("Customer details saved ✅");

    //             $('#customer_id_hidden').val(res.customer_id);
    //             $('#customerModal').removeClass('active');

    //             generateBillModal();

    //         } else {
    //             showCartToast("Something went wrong ❌");
    //         }
    //     })
    //     .catch(err => {
    //         console.error(err);
    //         showCartToast("Server error ❌");
    //     });

    // });
    //   ****firebase end************
</script>

<script>
    $(document).on('click', '.generateBillBtn', function(){
        generateBillModal();
    });
    function generateBillModal(){
        

        let itemsHtml = '';
        let cartId = $('#cart_id_hidden').val(); 
        

        $('#billSection .billorderpay_item').each(function(){

            let name = $(this).find('.billorderpay_item_text h4').text();
            let qtyPrice = $(this).find('.pricebill').text();
            let amount = $(this).find('.amountbx').text();

            itemsHtml += `
                <div class="invoice-item">
                    <div class="invoice-item-name">${name}<br><small>${qtyPrice}</small></div>
                    <div>${amount}</div>
                </div>
            `;
        });

        let subtotal = $('#billSection .price-row').first().find('span:last').text();
        let total = $('#billSection .price-row.total span:last').text();

        let invoiceHtml = `
            <div class="invoice-header">
                <h2>Your Restaurant</h2>
                <p>Table Bill Receipt</p>
            </div>

            ${itemsHtml}

            <div class="invoice-summary">
                <div class="invoice-row">
                    <span>Subtotal</span>
                    <span>${subtotal}</span>
                </div>

                <div class="invoice-total">
                    <span>Total </span>
                    <span>${total}</span>
                </div>
            </div>

            

            <div style="display:flex; justify-content:flex-end; margin-top:15px;">


                    <button class="printBillBtn"
                        data-cart="${cartId}"
                        style="padding:8px 15px; background:#fc6100; color:#fff; border:none; border-radius:30px;">
                        Download
                    </button>

            </div>
        `;

        $('#billModalContent').html(invoiceHtml);
        $('#billModal').addClass('active');

        // showCartToast("Bill generated 🧾");
    }

    $(document).on('click', '#closeBillModal', function(){
        $('#billModal').removeClass('active');
    });

    $(document).on('click', '#billModal', function(e){
        if($(e.target).is('#billModal')){
            $('#billModal').removeClass('active');
        }
    });
</script>


{{-- ********customer model script END************ --}}

{{-- *********Review section button start *************** --}}
<script>
    // $(document).on('click', '.reviewBtn', function(){

    //     let cartId = $('#cart_id_hidden').val(); 

    //     $('#reviewModal').addClass('active');

    //     loadReviewQuestions(cartId); // 🔥 load dynamic data
    // });

    function loadReviewQuestions(cartId){

        const meta = getCartMeta();

       fetch(`/review-questions?qrmenu=true&tenant_id=${encodeURIComponent(meta.tenantId)}`)
        .then(res => res.json())
        .then(res => {

            if(res.status){
                if(res.status === true && res.data && res.data.length > 0){
                    buildReviewSlider(res.data, cartId);
                     $('#reviewModal').addClass('active');
                    
                }
            }

        });
    }
</script>
<script>
    function buildReviewSlider(data, cartId){

        let html = '';
        
        data.forEach((item, index) => {

            html += `
            <div class="review-slide ${index === 0 ? 'active' : ''}" data-index="${index}">

                <h3>${item.title}</h3>

                ${
                    item.type === 'star' 
                    ? `
                    <div class="stars" data-id="${item.id}">
                        <span>⭐</span><span>⭐</span><span>⭐</span><span>⭐</span><span>⭐</span>
                    </div>
                    `
                    :
                    `<textarea placeholder="Write feedback..." data-id="${item.id}"></textarea>`
                }

                <div class="review-nav">
                    ${index > 0 ? '<button class="prevSlide">Back</button>' : ''}
                    ${index < data.length-1 
                        ? '<button class="nextSlide">Next</button>' 
                        : `<button class="submitReview" data-cart="${cartId}">Submit</button>`}
                </div>

            </div>`;
        });

        $('#reviewContent').html(html);
    }


    $(document).on('click', '.nextSlide', function(){

        let current = $(this).closest('.review-slide');
        current.removeClass('active').next().addClass('active');

    });

    $(document).on('click', '.prevSlide', function(){

        let current = $(this).closest('.review-slide');
        current.removeClass('active').prev().addClass('active');

    });



    $(document).on('click', '.stars span', function(){

        let index = $(this).index() + 1;

        $(this).parent().attr('data-rating', index);

        $(this).parent().find('span').css('opacity', '0.3');
        $(this).prevAll().addBack().css('opacity', '1');

    });
</script>
{{-- **********submit button review work here*********** --}}
<script>
    $(document).on('click', '.submitReview', function(){

        let cartId = $(this).data('cart');
        const meta = getCartMeta(); // tenant_id

        let reviews = [];

        // 🔥 loop all slides
        $('.review-slide').each(function(){

            let reviewTitleId = null;
            let rating = null;
            let reviewText = null;

            // ⭐ star
            let starBox = $(this).find('.stars');
            if(starBox.length){
                reviewTitleId = starBox.data('id');
                rating = starBox.attr('data-rating') || null;
            }

            // 📝 textarea
            let textarea = $(this).find('textarea');
            if(textarea.length){
                reviewTitleId = textarea.data('id');
                reviewText = textarea.val();
            }

            if(reviewTitleId){
                reviews.push({
                    review_title_id: reviewTitleId,
                    rating: rating,
                    review: reviewText
                });
            }
        });

        // 🔥 API call
        fetch('/submit-review', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                cart_id: cartId,
                tenant_id: meta.tenantId,
                reviews: reviews,
                qrmenu: true
            })
        })
        .then(res => res.json())
        .then(res => {

            if(res.status){
                showCartToast("Review submitted ✅");

                $('#reviewModal').removeClass('active');
            } else {
                showCartToast("Error saving review ❌");
            }

        })
        .catch(err => {
            console.error(err);
            showCartToast("Server error ❌");
        });

    });
</script>
{{-- *********Review section button end *************** --}}