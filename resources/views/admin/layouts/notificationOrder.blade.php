<style>
#liveNotificationAdmin {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #fff;
    border-left: 5px solid #28a745;
    padding: 15px;
    width: 280px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    border-radius: 8px;
    display: none;
    z-index: 9999;
}

#liveNotificationAdmin h4{
    margin: 0;
    font-size: 16px;
}

#liveNotificationAdmin p{
    margin: 5px 0 0;
    font-size: 14px;
}

#liveNotificationAdmin .closeBtnAdmin{
    position: absolute;
    top: 5px;
    right: 10px;
    cursor: pointer;
    font-weight: bold;
}
</style>

<div id="liveNotificationAdmin">
    <span class="closeBtnAdmin">✖</span>
    <h4 id="notifTitle"></h4>
    <p id="notifBody"></p>
</div>

@push('scripts')
<script>

let lastNotificationId = 0;
let pollingInterval = null;
let soundAllowed = false;

// 🔊 audio
let audioObj = new Audio("{{ asset('sound/happy.wav') }}");
audioObj.preload = 'auto';

// ✅ STRONG audio unlock
function unlockAudio() {
    if (soundAllowed) return;

    soundAllowed = true;

    audioObj.play().then(() => {
        audioObj.pause();
        audioObj.currentTime = 0;
        console.log('🔊 Audio unlocked');
    }).catch(err => {
        console.log('❌ Audio unlock failed:', err);
    });
}

// unlock on first user interaction
document.addEventListener('click', unlockAudio, { once: true });


// 🔊 play sound safely
function playNotificationSound(){
    if(!soundAllowed){
        console.log('❌ Sound blocked - click anywhere first');
        return;
    }

    audioObj.pause();
    audioObj.currentTime = 0;

    let playPromise = audioObj.play();

    if (playPromise !== undefined) {
        playPromise.catch(err => {
            console.log('❌ Play error:', err);
        });
    }
}


// 🔔 popup
function showNotification(title, body){

    console.log('🔥 SHOW CALLED:', title, body);

    let popup = document.getElementById('liveNotificationAdmin');
    let titleEl = document.getElementById('notifTitle');
    let bodyEl = document.getElementById('notifBody');

    if(!popup){
        console.log('❌ Popup NOT FOUND');
        return;
    }

    titleEl.innerText = title || 'Notification';
    bodyEl.innerText = body || '';

    popup.style.display = 'block';
    popup.style.opacity = '1';
    popup.style.zIndex = '999999';

    // auto hide
    setTimeout(() => {
        popup.style.display = 'none';
    }, 15000);
}


// ❌ close button
$(document).on('click', '#liveNotificationAdmin .closeBtnAdmin', function(){
    $('#liveNotificationAdmin').fadeOut();
});


// 🚀 polling
function startNotificationListener(){

    if(pollingInterval) return;

    console.log('✅ Kitchen Notification Listener Started');

    const userRoleId = {{ Auth::user()->role_id }};

    // const kitchenNotificationRoute = (userRoleId == 4)
    //     ? "{{ route('admin.kitchen.notification.check') }}"
    //     : "{{ route('admin.kitchen.notification.admincheck') }}";

    const kitchenNotificationRoute = "{{ route('admin.kitchen.notification.check') }}";

    pollingInterval = setInterval(() => {

        fetch(`${kitchenNotificationRoute}?last_id=${lastNotificationId}`)
        .then(res => res.json())
        .then(res => {

            console.log('📡 API:', res);

            if(!res.data){
                return;
            }

            let newId = parseInt(res.data.id);

            // ⚡ first load → skip sound
            if(lastNotificationId === 0){
                lastNotificationId = newId;
                console.log('⚡ Initial load skip sound');
                return;
            }

            // 🔥 new notification
            if(newId > lastNotificationId){

                lastNotificationId = newId;

                console.log('🔥 NEW NOTIFICATION');

                showNotification(res.data.title, res.data.body);
                playNotificationSound();

                if(typeof loadNotifications === 'function'){
                    loadNotifications();
                }
            }

        })
        .catch(err => console.error('❌ Fetch Error:', err));

    }, 3000);
}


// ✅ start on load
$(document).ready(function(){
    console.log('✅ Script Loaded');
    startNotificationListener();
});

</script>
@endpush