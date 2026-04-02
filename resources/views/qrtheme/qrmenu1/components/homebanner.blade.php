@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Facades\DB;

    $tenantId = request('tenant_id');

    $banners = DB::table('home_banners')
                ->where('tenant_id', $tenantId)
                ->where('status', 'active')
                ->whereNull('deleted_at')
                ->get();
@endphp

@if($banners->count() > 0)

<div id="bannerSlider" style="
    width:100%;
    height:15vh;
    overflow:hidden;
    position:relative;
">

    @foreach($banners as $index => $banner)

        @php
            $bgImage = '';

            // ✅ proper comment use karo
             
            if (!empty($banner->image)) {
                $bgImage = Storage::disk('s3')->url($banner->image);
            } else {
                // $bgImage = asset('qrmenu/images/splash.gif'); // fallback
            }
            // $bgImage = asset('qrmenu/images/newlunch.gif');
            
        @endphp

        <div class="slide" style="
            background:url('{{ $bgImage }}') no-repeat center;
            background-size: cover;
            width:100%;
            height:100%;
            position:absolute;
            top:0;
            left:0;
            opacity: {{ $index == 0 ? '1' : '0' }};
            transition: opacity 1s ease;
        ">
        </div>

    @endforeach

</div>

@endif
<script>
    let slides = document.querySelectorAll('#bannerSlider .slide');
    let current = 0;

    if(slides.length > 1){

        setInterval(() => {
            slides[current].style.opacity = 0;

            current = (current + 1) % slides.length;

            slides[current].style.opacity = 1;
        }, 3000); // 3 sec change

    }
</script>