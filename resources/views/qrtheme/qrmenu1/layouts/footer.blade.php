
    <!-- js links -->
    {{-- <script src="js/jquery.min.js"></script> --}}
    <script src="{{ asset('qrmenu/js/jquery.min.js') }}"></script>
    {{-- <script src="js/bootstrap.bundle.min.js"></script> --}}
    <script src="{{ asset('qrmenu/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    {{-- <script src="js/custom.js"></script> --}}
    <script src="{{ asset('qrmenu/js/custom.js') }}"></script>

<script>
  var swiper = new Swiper(".banner", {
    loop: true,
    autoHeight: true, // 🔥 free height
    spaceBetween: 10,

    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },

    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
  });


   var swiper = new Swiper(".productslider", {
      slidesPerView: 2,
      spaceBetween: 10,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });
</script>

    <!-- sidebar js start  -->
    <script>
        const menu = document.getElementById("menuBtn")
        const sidebar = document.getElementById("sidebar")
        const overlay = document.getElementById("overlay")
        const closeBtn = document.getElementById("closeBtn")

        menu.onclick = () => {

            sidebar.style.left = "0"
            overlay.style.opacity = "1"
            overlay.style.visibility = "visible"

        }

        closeBtn.onclick = () => {

            sidebar.style.left = "-260px"
            overlay.style.opacity = "0"
            overlay.style.visibility = "hidden"

        }

        overlay.onclick = () => {

            sidebar.style.left = "-260px"
            overlay.style.opacity = "0"
            overlay.style.visibility = "hidden"

        }
    </script>

    <!-- add button js  -->
    <script>
        document.querySelectorAll(".food-card").forEach(card => {

            const addBtn = card.querySelector(".add-btn");
            const counter = card.querySelector(".counter");
            const foodInfo = card.querySelector(".food-info");

            const minus = card.querySelector(".minus");
            const plus = card.querySelector(".plus");
            const count = card.querySelector(".count");

            let qty = 1;

            addBtn.onclick = () => {
                qty = 1;
                count.innerText = qty;

                addBtn.style.display = "none";
                counter.style.display = "flex";
                foodInfo.style.display = "none";
            };

            plus.onclick = () => {
                qty++;
                count.innerText = qty;
            };

            minus.onclick = () => {
                qty--;

                if (qty <= 0) {
                    counter.style.display = "none";
                    addBtn.style.display = "block";
                    foodInfo.style.display = "block";
                } else {
                    count.innerText = qty;
                }
            };

        });
    </script>

    <!-- food card slider js  -->
    <script>
        var swiper = new Swiper(".food-card-slider", {
            slidesPerView: 2,
            spaceBetween: 12,
            loop: true,
        });
    </script>

    <script>
        const cartBtn = document.querySelector(".home01-cart-box");
        const cartSidebar = document.getElementById("cartSidebar");
        const cartClose = document.getElementById("cartClose");

        cartBtn.onclick = () => {
            cartSidebar.classList.add("active");
        }

        cartClose.onclick = () => {
            cartSidebar.classList.remove("active");
        }
    </script>

    <!-- offer popoup js start  -->
    <script>
        const offerOpenBtn = document.querySelector("#openOfferBtn")
        const offerCloseBtn = document.querySelector("#closeOfferBtn")
        const offerOverlay = document.querySelector("#offerOverlayBtn")

        offerOpenBtn.addEventListener("click", () => {
            offerOverlay.classList.add("active")
        })

        offerCloseBtn.addEventListener("click", () => {
            offerOverlay.classList.remove("active")
        })

        offerOverlay.addEventListener("click", (e) => {
            if (e.target === offerOverlay) {
                offerOverlay.classList.remove("active")
            }
        })
    </script>
   

    {{-- <script>
        $(document).ready(function() {
            loadItems(); // 🔥 FIRST LOAD FIX
        });
        let searchTimeout;
        let foodSwiper;

        function initSwiper() {
            if(foodSwiper) foodSwiper.destroy(true, true);
            foodSwiper = new Swiper(".food-card-slider", {
                slidesPerView: 2,
                spaceBetween: 12,
                loop: false
            });
        }

        // COMMON FUNCTION (IMPORTANT 🔥)
        function loadItems(extraData = {}) {

            let q = $('#search_all').val();
            // let food_type = $('input[name="food_type"]:checked').val();
            let food_type = $('input[name="food_type"]:checked').val() || 'Veg';

            let data = {
                q: q,
                food_type: food_type,
                tenant_id: "{{ request('tenant_id') }}",
                table_id: "{{ request('table_id') }}",
                qrmenu: true,
                ...extraData
            };

            $.ajax({
                url: "{{ url()->current() }}",
                type: "GET",
                data: data,
                success: function(res) {
                    $('#items-load-section').html(res.itemHtml);
                    initSwiper();
                },
                error: function(err) {
                    console.error('Load failed:', err);
                }
            });
        }


        // 🔍 SEARCH
        $(document).on('keyup','#search_all', function() {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function() {
                loadItems();
            }, 300);
        });


        // 📂 CATEGORY FILTER
        $(document).on('click','.category-filter',function(){

            let category = $(this).data('category');

            $('.categoryBox').removeClass('active');
            $(this).addClass('active');

            loadItems({ category: category });

        });


        // 🥦 FOOD TYPE FILTER (NEW 🔥)
        $(document).on('change','.food-type-filter', function(){

            loadItems();

        });
    </script> --}}

    <script>
        let searchTimeout;
        let swipers = [];

        // ✅ INIT ALL PRODUCT SLIDERS
        function initSwiper() {

            // 🔥 old destroy
            swipers.forEach(swiper => swiper.destroy(true, true));
            swipers = [];

            
            document.querySelectorAll('.productslider').forEach((el) => {

                let swiper = new Swiper(el, {
                    slidesPerView: 2,   // ✅ always 2
                    spaceBetween: 10,
                    loop: false,

                    // ❌ pagination optional (safe)
                    pagination: {
                        el: el.querySelector('.swiper-pagination'),
                        clickable: true,
                    },

                    

                });

                swipers.push(swiper);
            });

            
        }

        // ✅ COMMON AJAX FUNCTION
        function loadItems(extraData = {}) {

            let q = $('#search_all').val();
            let food_type = $('input[name="food_type"]:checked').val() || 'Veg';

            let data = {
                q: q,
                food_type: food_type,
                tenant_id: "{{ request('tenant_id') }}",
                table_id: "{{ request('table_id') }}",
                qrmenu: true,
                ...extraData
            };

            $.ajax({
                url: "{{ url()->current() }}",
                type: "GET",
                data: data,

                beforeSend: function() {
                    $('#items-load-section').html(
                        '<div style="text-align:center;padding:20px;">Loading...</div>'
                    );
                },

                success: function(res) {

                    // ✅ IMPORTANT FIX
                    $('#items-load-section').replaceWith(res.itemHtml);

                    // ✅ re-init swiper after DOM update
                    setTimeout(() => {
                        initSwiper();
                    }, 100);
                },

                error: function(err) {
                    console.error('Load failed:', err);
                }
            });
        }

        // ✅ FIRST LOAD
        $(document).ready(function () {
            loadItems();
        });

        // 🔍 SEARCH
        $(document).on('keyup', '#search_all', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                loadItems();
            }, 300);
        });

        // 📂 CATEGORY FILTER
        $(document).on('click', '.category-filter', function () {

            let category = $(this).data('category');

            $('.categoryBox').removeClass('active');
            $(this).addClass('active');

            loadItems({ category: category });
        });

        // 🥦 FOOD TYPE FILTER
        $(document).on('change', '.food-type-filter', function () {
            loadItems();
        });

    </script>
<script>

    document.addEventListener("click", function(e){

        if(e.target.closest(".openAllItems")){
            document.getElementById("allItemsOverlay").classList.add("active");
        }

        if(e.target.closest("#closeAllItems")){
            document.getElementById("allItemsOverlay").classList.remove("active");
        }

    });

</script>

<script>
    // Get cart sidebar and close button
    const cartSidebar = document.getElementById('cartSidebar');
    const cartCloseBtn = document.getElementById('cartCloseBtn');

    // Hide cart sidebar when clicking the back arrow
    cartCloseBtn.addEventListener('click', () => {
        cartSidebar.style.display = 'none';
    });

    // Optional: Show cart function if needed
    function openCart() {
        cartSidebar.style.display = 'block';
    }
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cartIcon = document.querySelector('.home01-cart-box');
    const cartContainer = document.getElementById('cartContainer');

    if(cartIcon){
        cartIcon.addEventListener('click', () => {

                console.log('Cart button clicked!'); 
            const tableId = cartIcon.dataset.table;
            const tenantId = cartIcon.dataset.tenant;
            const qrmenu  = true;

            fetch(`/cart/ajax?tenant_id=${tenantId}&table_no=${tableId}&qrmenu=${qrmenu}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.text())
            .then(html => {
                // Inject the cart HTML
                cartContainer.innerHTML = html;

                // After injection, select sidebar and close button
                const cartSidebar = document.getElementById('cartSidebar');
                const cartClose   = document.getElementById('cartClose');

                // Open sidebar
                if(cartSidebar) cartSidebar.classList.add('active');

                // Close button click
                if(cartClose){
                    cartClose.addEventListener('click', () => {
                        cartSidebar.classList.remove('active');
                    });
                }

                // OPTIONAL: attach qty + / - and remove item events here
            })
            .catch(err => console.error('AJAX cart load error:', err));
        });
    }
});
</script>



</body>

</html>