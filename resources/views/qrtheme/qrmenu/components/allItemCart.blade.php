@php
// $imageSrc = $item->image 
//     ? asset('items/' . $item->image) 
//     : asset('adminAssests/imgfood/food-1.png');

       $imageSrc = asset('adminAssests/imgfood/food-1.png');

    if (isset($item->image) && trim($item->image) !== '') {
        try {
          $imageSrc = Storage::disk('s3')->url($item->image);
        } catch (\Exception $e) {
       $imageSrc = asset('adminAssests/imgfood/food-1.png');
        }
    }

@endphp

<div class="food-card">

    <div class="food-img">
        <img src="{{ $imageSrc }}" alt="">
    </div>

    <div class="food-content-box">

        <h3>{{ $item->item_name }}</h3>

        <h4 class="pricebx">₹ {{ $item->price ?? '0.00' }}</h4>

        <div class="food-bottom-box">

            <div class="food-info">
                <span class="rating">
                    4 <i class="fa-solid fa-star"></i>
                </span>

                <span class="time">⏱ 30min</span>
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