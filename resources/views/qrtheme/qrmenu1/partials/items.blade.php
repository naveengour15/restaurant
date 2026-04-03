{{-- 
@php
$items = $data['items'] ?? collect();

@endphp

<div class="food-card-box">

    @if($items->count() >= 1)

        <div class="itembx">
            @foreach($items as $item)
                <div class="itembx_box">
                    @include('qrtheme.'.request()->tenant->qr_theme.'.components.itemCart',[
                        'item' => $item
                    ])
                </div>
            @endforeach

        
        </div>
        
    @else
    
        <div class="no-items-text" style="padding:20px; text-align:center; color:#888;">
            No items found
        </div>
    @endif

</div> --}}

<div class="items-load-section">

    {{-- ************home section dyanmic menu*************** --}}
    @foreach($data['home_sections'] as $section)

        @php
            
            $classProductSlider = ($loop->first) ? 'productslider' : 'productslider1';
        @endphp
         <div class="alltitle">
            <div class="alltitle_left">
                {{ $section['title'] }}
        </div>
         <div class="alltitle_right">
            {{-- <a href="">
                View All
            </a> --}}
        </div>
        </div>

        <div class="swiper {{ $classProductSlider }}">
            <div class="swiper-wrapper">

                @foreach ($section['items'] as $item)
                    <div class="swiper-slide">
                        @include(
                            'qrtheme.' . request()->tenant->qr_theme . '.components.itemCart',
                            ['item' => $item]
                        )
                    </div>
                @endforeach

            </div>
        </div>

    @endforeach
    {{-- ************home section end*************** --}}


    {{-- ✅ Recommended Section --}}
    @if($data['items']->count() > 0)

    
        <div class="alltitle">
            <div class="alltitle_left">
                Recommended
        </div>
         <div class="alltitle_right">
            {{-- <a href="">
                View All
            </a> --}}
        </div>
        </div>

        <div class="swiper productslider1">
            <div class="swiper-wrapper">

                @foreach ($data['items'] as $item)
                    <div class="swiper-slide">
                        @include(
                            'qrtheme.' . request()->tenant->qr_theme . '.components.itemCart',
                            ['item' => $item]
                        )
                    </div>
                @endforeach

            </div>
        </div>

    @endif

</div>