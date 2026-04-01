{{-- <h3>Loading Menu...</h3>
    <div id="timer" style="font-size:40px;font-weight:bold;">5</div>
</div> --}}

@php
    $hour = now()->format('H');

    if ($hour >= 6 && $hour < 11) {
        $bgImage = 'splash.gif';
    } elseif ($hour >= 11 && $hour < 17) {
        $bgImage = 'newlunch.gif';
    } else {
       $bgImage = 'dinner.gif';
    }
@endphp


<div id="timer" style="background:url({{ asset('qrmenu/images/' . $bgImage) }}) no-repeat center; width:100%; height:100vh;     background-size: cover;">
        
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