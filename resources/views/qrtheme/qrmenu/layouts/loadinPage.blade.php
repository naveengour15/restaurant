<h3>Loading Menu...</h3>
    <div id="timer" style="font-size:40px;font-weight:bold;">5</div>
</div>

<div id="mainContent" style="display:none;">
    {{-- 👉 your existing page content --}}
</div>
<script>
    let timeLeft = 5;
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