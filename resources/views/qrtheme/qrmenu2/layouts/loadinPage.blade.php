@php
    $hour = now()->format('H');

    if ($hour >= 6 && $hour < 11) {
        $bgImage = asset('qrmenu/images/splash.gif');
    } elseif ($hour >= 11 && $hour < 17) {
        $bgImage = asset('qrmenu/images/newlunch.gif');
    } else {
        $bgImage = asset('qrmenu/images/dinner.gif');
    }
@endphp

<!-- ✅ Splash Screen -->
<div id="splashScreen" style="
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: url('{{ $bgImage }}') no-repeat center center;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
">

    <!-- Optional Loader -->
    {{-- <div id="loader" style="
        background: rgba(0,0,0,0.5);
        padding: 15px 25px;
        border-radius: 10px;
        color: #fff;
        font-size: 20px;
        font-weight: bold;
    ">
        
    </div> --}}

</div>

<!-- ✅ Main Content -->
<div id="mainContent" style="display:none;">
    {{-- 👉 your existing page content --}}
</div>

<!-- ✅ Styles -->
<style>
    /* Responsive text */
    #loader {
        font-size: 18px;
    }

    @media (max-width: 768px) {
        #loader {
            font-size: 16px;
            padding: 10px 15px;
        }
    }

    /* Fade out animation */
    .fade-out {
        opacity: 0;
        transition: opacity 0.8s ease;
    }
</style>

<!-- ✅ Script -->
<script>
    let timeLeft = 2; // seconds

    const splash = document.getElementById('splashScreen');
    const mainContent = document.getElementById('mainContent');

    const countdown = setInterval(() => {
        timeLeft--;

        if (timeLeft <= 0) {
            clearInterval(countdown);

            // ✅ smooth fade
            splash.classList.add('fade-out');

            setTimeout(() => {
                splash.style.display = 'none';
                mainContent.style.display = 'block';
            }, 800); // match transition time
        }

    }, 1000);
</script>