
    <!-- js links -->
    {{-- <script src="js/jquery.min.js"></script> --}}
    <script src="{{ asset('qrmenu/js/jquery.min.js') }}"></script>
    {{-- <script src="js/bootstrap.bundle.min.js"></script> --}}
    <script src="{{ asset('qrmenu/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    {{-- <script src="js/custom.js"></script> --}}
    <script src="{{ asset('qrmenu/js/custom.js') }}"></script>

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
</body>

</html>