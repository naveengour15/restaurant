<script>
const cartQtyUpdateUrl = "{{ route('cart.qty-update') }}";
const cartDeleteUrl = "{{ route('cart.item.delete') }}";
const cartAddUrl = "{{ route('cart.item.add') }}";
let sendToKitchenUrl = "{{ route('send.to.kitchen') }}";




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
            row.find('.decrease').prop('disabled', res.qty <= 1);

            $('#cartTotalPrice').text('₹ '+res.cartTotal);
            $('#cartTotalQty').text('Total ('+res.cartQty+' items)');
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

            row.remove();

            $('#cartTotalPrice').text('₹ '+res.cartTotal);
            $('#cartTotalQty').text('Total ('+res.cartQty+' items)');

            if(res.cartQty == 0){
                // ✅ Cart empty text
                $('#cartItems').html('<p style="text-align:center;">Cart Empty</p>');

                // 🔥 HIDE PRICE BOX
                $('.home01-price-box').hide();

                // 🔥 HIDE ORDER BUTTON
                $('.home01-checkout-btn').hide();
            S}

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
                    variants.forEach(v => {
                        const qty = variantQty[v.id] || 0;
                        html += `
                        <div class="variant-item">
                            <div class="variant-left">
                                <img src="${itemimg ? '/items/'+itemimg : '/adminAssests/imgfood/food-1.png'}" alt="${v.name}">
                                <div class="item-text">
                                    <h4>${v.name}</h4>
                                    <span>₹ ${v.price}</span>
                                </div>
                            </div>
                            <div class="variant-right">
                                <button class="decrease" data-id="${itemId}" data-variant-id="${v.id}" ${qty <= 0 ? 'disabled' : ''}>-</button>
                                <span class="qty" id="qty-${v.id}">${qty}</span>
                                <button class="increase" data-id="${itemId}" data-variant-id="${v.id}">+</button>
                            </div>
                        </div>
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

        // Quantity buttons
        $(document).on('click', '.increase', function() {
            const id = $(this).data('variant-id');
            let qtyEl = $(`#qty-${id}`);
            qtyEl.text(parseInt(qtyEl.text()) + 1);
        });

        $(document).on('click', '.decrease', function() {
            const id = $(this).data('variant-id');
            let qtyEl = $(`#qty-${id}`);
            let qty = parseInt(qtyEl.text());
            if (qty > 0) qtyEl.text(qty - 1);
        });

    });
</script>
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

document.addEventListener('DOMContentLoaded', function () {

    const viewBillBtn = document.querySelector('.orderviewbtn');
    const billContainer = document.getElementById('billContainer');

    if(viewBillBtn){

        viewBillBtn.addEventListener('click', function () {

            const tableId = this.dataset.table;
            const tenantId = this.dataset.tenant;
            const qrmenu = this.dataset.qrmenu;

            fetch(`/bill/ajax?tenant_id=${tenantId}&table_no=${tableId}&qrmenu=${qrmenu}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.text())
            .then(html => {

                // 🔥 inject HTML
                billContainer.innerHTML = html;

                // 🔥 open bill
                const billSection = document.getElementById('billSection');
                if(billSection){
                    setTimeout(() => {
                        billSection.classList.add('active');
                    }, 50);
                }

            })
            .catch(err => console.error('Bill load error:', err));
        });
    }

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
        const qrmenu   = "{{ request('qrmenu') }}";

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
    document.addEventListener('DOMContentLoaded', function () {
        loadSendCard(); // 🔥 auto load
    });
</script>
