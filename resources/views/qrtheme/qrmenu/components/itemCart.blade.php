@php
// echo "<pre>";
// print_r($item);
// die;
$imageSrc = $item->image 
    ? asset('items/' . $item->image) 
    : asset('adminAssests/imgfood/food-1.png');
@endphp

<div class="swiper-slide">
    
    <div class="food-card">

        <div class="food-img">
            <img src="{{ $imageSrc }}" alt="{{ $item->item_name }}">
        </div>

        <div class="food-content-box">

            <h3>{{ $item->item_name }}</h3>

            {{-- optional description --}}
            {{-- <p>{{ $item->description ?? '' }}</p> --}}

            <h4 class="pricebx">
                ₹ {{ number_format($item->price ?? 0, 2) }}
            </h4>

            <div class="food-bottom-box">

                <div class="food-info">

                    <span class="rating">
                        4 <i class="fa-solid fa-star"></i>
                    </span>

                    <span class="time">
                        ⏱ 30min
                    </span>

                </div>

                <div class="add-section">

                    <button class="add-btn">+</button>

                    <div class="counter">
                        <button class="minus">-</button>
                        <span class="count">1</span>
                        <button class="plus">+</button>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>