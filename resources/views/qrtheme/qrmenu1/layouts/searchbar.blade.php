{{-- 🔍 Floating Button --}}
<button id="openSearchBtn" class="search-float-btn">
    🔍
</button>

{{-- 🔝 Search Bar --}}
<div id="searchBarWrapper" class="search-bar-wrapper">

    <div class="search">
        <input type="text" id="search_all" placeholder="What would you like to eat?">
        <span id="closeSearchBtn">✖</span>
    </div>

</div>

<style>

/* Floating Button */
.search-float-btn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: #ff6b00;
    color: #fff;
    font-size: 22px;
    border: none;
    z-index: 99999;
    cursor: pointer;
}

/* Wrapper */
.search-bar-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: #fff;
    padding: 10px;
    transform: translateY(-120%);
    transition: 0.3s ease;
    z-index: 100000;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

/* Show */
.search-bar-wrapper.active {
    transform: translateY(0);
}

/* Search Box */
.search {
    display: flex;
    background: #f5f5f5;
    border-radius: 10px;
    padding: 8px;
    align-items: center;
}

/* Input */
.search input {
    flex: 1;
    border: none;
    background: transparent;
    padding: 8px;
    outline: none;
    font-size: 14px;
}

/* Close */
#closeSearchBtn {
    cursor: pointer;
    font-size: 18px;
    margin-left: 10px;
}

</style>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const openBtn = document.getElementById('openSearchBtn');
    const closeBtn = document.getElementById('closeSearchBtn');
    const wrapper = document.getElementById('searchBarWrapper');
    const input = document.getElementById('search_all');

    // 🔍 OPEN SEARCH
    openBtn.addEventListener('click', function () {
        wrapper.classList.add('active');

        setTimeout(() => {
            input.focus();
        }, 200);
    });

    // ❌ CLOSE BUTTON
    closeBtn.addEventListener('click', function () {
        wrapper.classList.remove('active');

        // ✅ reset search
        input.value = '';

        if (typeof loadItems === "function") {
            loadItems();
        }
    });

    // 🔥 OUTSIDE CLICK CLOSE
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.search') && !e.target.closest('#openSearchBtn')) {

            wrapper.classList.remove('active');

            input.value = '';

            if (typeof loadItems === "function") {
                loadItems();
            }
        }
    });

    // ⌨️ ESC KEY CLOSE
    document.addEventListener('keydown', function(e){
        if(e.key === 'Escape'){
            wrapper.classList.remove('active');
            input.value = '';

            if (typeof loadItems === "function") {
                loadItems();
            }
        }
    });

});

</script>