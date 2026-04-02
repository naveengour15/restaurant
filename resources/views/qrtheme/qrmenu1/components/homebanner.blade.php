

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

<!-- Swiper -->
<div class="swiper banner" style="//padding: 10px 0;">
  <div class="swiper-wrapper">

    @foreach($banners as $banner)

        @php
            $image = !empty($banner->image) 
                ? Storage::disk('s3')->url($banner->image) 
                : '';
        @endphp

        <div class="swiper-slide">
          <img src="{{ $image }}" alt="banner">
        </div>

    @endforeach

  </div>

  {{-- <div class="swiper-pagination"></div> --}}
</div>

@endif
