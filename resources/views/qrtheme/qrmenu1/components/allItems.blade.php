
@php
$items = $data['items'] ?? collect();
@endphp

<div class="all-items-overlay" id="allItemsOverlay">
    <div class="all-items-container">

        <div class="foodDetail-header">
            <a href="javascript:void(0)" id="closeAllItems">
                <i class="fa-solid fa-chevron-left arrowIcon"></i>
            </a>
            <h3>All Items open</h3>
        </div>

        <div class="foodDetail-card-box">
            @foreach($items as $item)
                <div class="all-item">
                    @include('qrtheme.'.request()->tenant->qr_theme.'.components.itemCart',[
                        'item' => $item
                    ])
                </div>
            @endforeach
        </div>

    </div>
</div>

<style>
    /* Overlay container */
.all-items-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #fff;
    z-index: 9999;
    overflow-y: auto;
    display: none; /* hidden by default */
    padding: 20px;
    box-sizing: border-box;
}

/* Active state: show overlay */
.all-items-overlay.active {
    display: block;
}

/* Inner container for items */
/* Container for all items */
.all-items-container {
    display: flex;       /* use flex layout */
    flex-wrap: wrap;     /* allow multiple rows */
    gap: 10px;           /* spacing between items */
    justify-content: space-between; /* optional, to spread items */
    max-width: 380px;
    margin: 20px auto;
    padding: 10px;
    box-sizing: border-box;
}

/* Individual item */
.all-item {
    flex: 0 0 48%;       /* each item takes ~48% width, 2 per row */
    box-sizing: border-box;
    margin-bottom: 10px; /* spacing between rows */
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    text-align: center;
}

/* Optional: image inside item */
.all-item img {
    width: 100%;
    height: auto;
    display: block;
}
.swiper-slide {
    height: auto !important; /* override height:100% */
}


    </style>