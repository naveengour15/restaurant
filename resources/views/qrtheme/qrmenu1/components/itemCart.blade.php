@php
    // echo "<pre>";
    // print_r($item);
    // die;
    // $imageSrc = $item->image ? asset('items/' . $item->image) : asset('adminAssests/imgfood/food-1.png');
@endphp

<div style="width:100%;">

    <div class="food-card">

        <div class="food-img openItemVariant"  data-id="{{ $item->id }}" data-name="{{ $item->item_name }}"
                    data-itemimg="{{ Storage::disk('s3')->url($item->image) }}"
                    data-tenant="{{ request('tenant_id') }}"
                    data-table="{{ request('table_id') }}">
            {{-- <img src="https://i.pinimg.com/originals/02/f2/d1/02f2d1c196a9cf3bc1f577dd9b7c4665.gif"> --}}
<img src="{{ Storage::disk('s3')->url($item->image) }}" alt="{{ $item->item_name }}">
            <div class="priceop">
                  ₹ {{ optional($item->variations->first())->price 
                        ? (int) $item->variations->first()->price                       
                    : 0 
                }}
            </div>     
            
            <div class="timingcokk"> ⏱ {{ $item->cooking_time }} min</div>
            
        </div>

       
      

    </div>
 <div class="food-content-box">

            {{-- <h3>{{ $item->item_name }}</h3> --}}
            <h3>
                {{ $item->item_name }} 
                {{-- {{ ($item->variations && $item->variations->count()) 
                    ? '(' . $item->variations->pluck('size')->implode(' | ') . ')' 
                    : '' 
                }} --}}
            </h3>

        </div>
         
</div>




{{-- ***********item vairnt file code here************* --}}
<!-- Item Variant Modal (one per page) -->
