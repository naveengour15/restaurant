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