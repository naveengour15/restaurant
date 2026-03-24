
@php
$items = $data['items'] ?? collect();

@endphp

{{-- <div class="section-title-box">
    <h4>Open Restaurants</h4>

    <a href="javascript:void(0)" class="openAllItems" data-category="all">
    See All filter
    <svg width="7" height="12" viewBox="0 0 7 12">
        <path d="M1 11L6 6L1 1" stroke="#A0A5BA" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" />
    </svg>
</a>
</div> --}}


<div class="food-card-box">

@if($items->count() > 1)

    {{-- Slider when more than 1 item --}}
    <div class="swiper food-card-slider">
        <div class="swiper-wrapper">

            @foreach($items as $item)

   
                @include('qrtheme.'.request()->tenant->qr_theme.'.components.itemCart',[
                    'item' => $item
                ])

            @endforeach

        </div>
    </div>

 @elseif($items->count() == 1)
   
   
    @foreach($items as $item)


        <div style="max-width:250px;">
            @include('qrtheme.'.request()->tenant->qr_theme.'.components.itemCart',[
                'item' => $item
            ])
        </div>

    @endforeach


 @else
        {{-- No items found --}}
        <div class="no-items-text" style="padding:20px; text-align:center; color:#888;">
            No items found
        </div>
    @endif

</div>