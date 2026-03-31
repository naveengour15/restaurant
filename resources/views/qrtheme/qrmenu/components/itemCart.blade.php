@php
    // echo "<pre>";
    // print_r($item);
    // die;
    // $imageSrc = $item->image ? asset('items/' . $item->image) : asset('adminAssests/imgfood/food-1.png');
    $itemImage = asset('adminAssests/imgfood/food-1.png');

    if (isset($item->image) && trim($item->image) !== '') {
        try {
            $itemImage = Storage::disk('s3')->url($item->image);
        } catch (\Exception $e) {
            $itemImage = asset('adminAssests/imgfood/food-1.png');
        }
    }

@endphp

<div>

    <div class="food-card">

        <div class="food-img">
            <img src="{{ $itemImage }}" alt="{{ $item->item_name }}">
        </div>

        <div class="food-content-box">

            {{-- <h3>{{ $item->item_name }}</h3> --}}
            <h3>
                {{ $item->item_name }} 
                {{ ($item->variations && $item->variations->count()) 
                    ? '(' . $item->variations->pluck('size')->implode(' | ') . ')' 
                    : '' 
                }}
            </h3>

            {{-- optional description --}}
            {{-- <p>{{ $item->description ?? '' }}</p> --}}

           <h4 class="pricebx">
                ₹ {{ ($item->variations && $item->variations->count()) 
                    ? $item->variations->pluck('price')->map(function($p){
                        return (int)$p; //  decimal remove
                    })->implode(' | ') 
                    : 0 
                }}
            </h4>

            <div class="food-bottom-box">

                <div class="food-info">

                    <span class="rating">
                        4 <i class="fa-solid fa-star"></i>
                    </span>

                    <span class="time">
                       {{-- ⏱ {{ \Carbon\Carbon::parse($item->cooking_time)->format('i') }} min --}}
                       ⏱ {{ $item->cooking_time }} min
                    </span>

                </div>

                {{-- <div class="add-section">

                    
                    <button class="add-btn ">+</button>
                    

                    <div class="counter">
                        <button class="minus">-</button>
                        <span class="count">1</span>
                        <button class="plus">+</button>
                    </div>

                </div> --}}

                <button class="openItemVariant" data-id="{{ $item->id }}" data-name="{{ $item->item_name }}"
                    {{-- data-itemimg="{{ Storage::disk('s3')->url($item->image) }}" --}}
              
                          data-itemimg="{{ $itemImage }}"
                    data-tenant="{{ request('tenant_id') }}"
                    data-table="{{ request('table_id') }}"
                    style="background-color:#fc6100; color:#fff; border:none; width:32px; height:32px; border-radius:50%; font-size:1rem; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                    +
                </button>

                {{-- <div class="add-section">

                    <button class="add-btn" data-id="{{ $item->id }}">+</button>

                    <div class="counter" style="display:none;">

                    <button class="count decrease" data-id="{{ $item->id }}">-</button>

                    <span class="countNum">1</span>

                    <button class="count increase" data-id="{{ $item->id }}">+</button>

                    </div>

                </div> --}}



            </div>

        </div>

    </div>

</div>




{{-- ***********item vairnt file code here************* --}}
<!-- Item Variant Modal (one per page) -->
