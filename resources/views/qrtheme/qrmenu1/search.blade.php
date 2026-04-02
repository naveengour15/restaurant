@extends('qrtheme.' . request()->tenant->qr_theme . '.layouts.app')

@section('content')

<div class="search-page">

    {{-- 🔍 HEADER --}}
    <div class="search-page-header">

        <button id="closeSearchPage" class="back-btn">←</button>

        <div class="search-box">
            <input type="text" id="search_all" placeholder="Search food..." autofocus>
        </div>

    </div>

    {{-- 📦 ITEMS --}}
    <div id="items-load-section" class="items-container">

        {{-- DEFAULT EMPTY --}}
        <div class="empty-search">
            <p>🔍 Search for your favorite food</p>
        </div>

    </div>

</div>

<style>

/* 🔥 BODY FIX (VERY IMPORTANT) */
html, body {
    height: 100%;
    background: #fff !important;
}

/* 🔥 MAIN PAGE FIX */
.search-page {
    min-height: 100vh;
    background: #fff;
    display: flex;
    flex-direction: column;
}

/* HEADER */
.search-page-header {
    position: sticky;
    top: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* BACK BUTTON */
.back-btn {
    background: #ff6b00;
    color: #fff;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    font-size: 18px;
}

/* SEARCH BOX */
.search-box {
    flex: 1;
    background: #f5f5f5;
    border-radius: 12px;
    padding: 6px 10px;
}

.search-box input {
    width: 100%;
    border: none;
    background: transparent;
    padding: 8px;
    outline: none;
}

/* ITEMS */
.items-container {
    flex: 1; /* ✅ fill remaining space */
    padding: 10px;
}

/* EMPTY */
.empty-search {
    text-align: center;
    color: #999;
    margin-top: 60px;
}

</style>

<script>

document.addEventListener('DOMContentLoaded', function () {

    let searchTimeout;

    // 🔙 BACK
    document.getElementById('closeSearchPage').addEventListener('click', function () {

        let tenant_id = "{{ request('tenant_id') }}";
        let table_id = "{{ request('table_id') }}";

        window.location.href =
            `${window.location.origin}/?qrmenu=true&tenant_id=${tenant_id}&table_id=${table_id}`;
    });

    // 🔍 SEARCH
    $('#search_all').on('keyup', function () {

        let value = $(this).val().trim();

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(function () {

            if (value === '') {

                $('#items-load-section').html(`
                    <div class="empty-search">
                        <p>🔍 Search for your favorite food</p>
                    </div>
                `);

                return;
            }

            loadItems();

        }, 300);

    });

});

</script>

@endsection