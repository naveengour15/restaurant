{{-- <h3>Loading Menu...</h3>
    <div id="timer" style="font-size:40px;font-weight:bold;">5</div>
</div> --}}

{{-- @php
    $hour = now()->format('H');

    if ($hour >= 6 && $hour < 11) {
        $bgImage = 'splash.gif';
    } elseif ($hour >= 11 && $hour < 17) {
        $bgImage = 'newlunch.gif';
    } else {
       $bgImage = 'dinner.gif';
    }
@endphp --}}

@php
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Facades\DB;

    $tenantId = request('tenant_id');
    $currentTime = Carbon::now()->format('H:i:s');

    $banner = DB::table('banners')
        ->where('tenant_id', $tenantId)
        ->where('status', 'active')
        ->whereTime('start_time', '<=', $currentTime)
        ->whereTime('end_time', '>=', $currentTime)
        ->first();
    $bgImage = asset('qrmenu/images/splash.gif');
    if ($banner && !empty($banner->image)) {
        $bgImage = Storage::disk('s3')->url($banner->image);
        // $bgImage = Storage::disk('s3')->url('chalorestaurant/items/69c7d87ce0069.webp');
    } else {
        // fallback default images (same tumhara logic)
        $hour = now()->format('H');

        if ($hour >= 6 && $hour < 11) {
            $bgImage = asset('qrmenu/images/splash.gif');
        } elseif ($hour >= 11 && $hour < 17) {
            $bgImage = asset('qrmenu/images/newlunch.gif');
        } else {
            $bgImage = asset('qrmenu/images/dinner.gif');
        }
    }
@endphp





<div id="timer" style="background:url('{{ $bgImage }}') no-repeat center; width:100%; height:100vh;     background-size: cover;">
        
    </div>

<div id="mainContent" style="display:none;">
    {{-- 👉 your existing page content --}}
</div>
<script>
    let timeLeft = 2;
    const timerEl = document.getElementById('timer');

    const countdown = setInterval(() => {
        timeLeft--;
        timerEl.innerText = timeLeft;

        if (timeLeft <= 0) {
            clearInterval(countdown);

            document.getElementById('loadingScreen').style.display = 'none';
            document.getElementById('mainContent').style.display = 'block';
        }
    }, 1000);
</script>