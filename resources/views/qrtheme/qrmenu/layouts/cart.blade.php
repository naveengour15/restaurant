<script>
const cartQtyUpdateUrl = "{{ route('cart.qty-update') }}";
const cartDeleteUrl = "{{ route('cart.item.delete') }}";
const cartAddUrl = "{{ route('cart.item.add') }}";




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

$(document).on('click','.increase, .decrease',function(){

    console.log('increase/decrease clicked');

    let btn = $(this);
    let itemId = btn.data('id');
    let type = btn.hasClass('increase') ? 'increase' : 'decrease';
    let row = btn.closest('.cart-item');

    const meta = getCartMeta();

    fetch(cartQtyUpdateUrl,{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-Requested-With':'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            item_id:itemId,
            type:type,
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

            row.find('.countNum').text(res.qty);
            row.find('.itemTotal').text(res.itemTotal);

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
                $('#cartItems').html('<p style="text-align:center;">Cart Empty</p>');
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




<script>
$(document).ready(function() {

    const variantOverlay = $("#itemVariantOverlay");
    const variantItemName = $("#variantItemName");
    const variantList = $("#variantList");

    $(document).on('click', '.openItemVariant', function() {
        const itemId = $(this).data('id');
        const itemName = $(this).data('name');

        // If you have tenant/table in JS (from page data)
        const tenantId = $(this).data('tenant') || "{{ request('tenant_id') }}";
        const tableId  = $(this).data('table')  || "{{ request('table_id') }}";

        // Set dynamic item name in modal
        variantItemName.text(itemName);

        // Clear previous variants
        variantList.html('<p>Loading variants...</p>');

        // AJAX call to fetch variants
        $.ajax({
            url: `/item-variants/${itemId}`,
            type: 'GET',
            data: {
                tenant_id: tenantId,
                table_id: tableId,
                 qrmenu:1
            },
            success: function(res) {
                
                const variants = res.variants;

                if (variants.length === 0) {
                    variantList.html('<p>No variants available</p>');
                    return;
                }

                let html = '';
                variants.forEach(v => {
                    html += `
                    <div class="variant-item">
                        <div class="variant-left">
                            <h4>${v.name}</h4>
                            <p>₹ ${v.price}</p>
                        </div>
                        <div class="variant-right">
                            <div class="variant-right">
                                <button class="add-btn-varient"
                                        data-id="${itemId}"       
                                        data-variant-id="${v.id}">+</button>
                            </div>
                        </div>
                    </div>
                    `;
                });

                variantList.html(html);
            },
            error: function() {
                variantList.html('<p>Error fetching variants</p>');
            }
        });

        // Show modal
        variantOverlay.addClass("filter-overlay-active");
    });

    // Close modal
    $(document).on('click', '#closeItemVariant', function() {
        variantOverlay.removeClass("filter-overlay-active");
    });

});
</script>