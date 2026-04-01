<style>
#liveNotification {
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
#liveNotification h4{
    margin: 0;
    font-size: 16px;
}

#liveNotification p{
    margin: 5px 0 0;
    font-size: 14px;
}
#liveNotification .closeBtn{
    position: absolute;
    top: 5px;
    right: 10px;
    cursor: pointer;
    font-weight: bold;
}
</style>





@push('scripts')
<script>

let lastNotificationId = 0;
let pollingInterval = null;
let soundAllowed = false;

// 🔊 audio object (global)
let audioObj = new Audio("{{ asset('sound/bell.wav') }}");

// ✅ sound unlock (IMPORTANT)
document.addEventListener('click', () => {
    soundAllowed = true;

    audioObj.play().then(() => {
        audioObj.pause();
        audioObj.currentTime = 0;
    }).catch(() => {});
});

// 🔥 meta
function getMetaData(){
    return {
        receiver_type : "user",
        tenantId : "{{ request('tenant_id') }}",
        tableId  : "{{ request('table_id') }}",
        qrmenu   : 1
    };
}

// 🔊 play sound
function playNotificationSound(){
    if(!soundAllowed){
        console.log('❌ Sound blocked (click required)');
        return;
    }

    audioObj.currentTime = 0;
    audioObj.play().catch(e => console.log('Sound error:', e));
}

// 🔔 show popup
function showNotification(title, body){

    console.log('🔥 SHOW CALLED:', title, body);

    let popup = document.getElementById('liveNotification');
    let titleEl = document.getElementById('notifTitle');
    let bodyEl = document.getElementById('notifBody');

    if(!popup){
        console.log('❌ Popup NOT FOUND');
        return;
    }

    // ✅ set text
    titleEl.innerText = title || 'Notification';
    bodyEl.innerText = body || '';

    // ✅ FORCE SHOW (important)
    popup.style.display = 'block';
    popup.style.opacity = '1';

    // ✅ bring to front
    popup.style.zIndex = '999999';

    // ✅ animation (optional smooth)
    popup.style.transform = 'translateY(0px)';

    // auto hide
    setTimeout(() => {
        popup.style.display = 'none';
    }, 15000);
}

// ❌ close btn
$(document).on('click', '#liveNotification .closeBtn', function(){
    $('#liveNotification').fadeOut();
});

// 🚀 polling
function startNotificationListener(){

    if(pollingInterval) return;

    const meta = getMetaData();

    if(!meta.tenantId || !meta.tableId){
        console.log('❌ Missing params');
        return;
    }

    console.log('✅ Notification Listener Started');

    pollingInterval = setInterval(() => {

        fetch(`/notification/check?tenant_id=${meta.tenantId}&table_id=${meta.tableId}&receiver_type=${meta.receiver_type}&qrmenu=${meta.qrmenu}&last_id=${lastNotificationId}`)
        .then(res => res.json())
        .then(res => {

            console.log('📡 API:', res);

            // ❌ if no data
            if(!res.data){
                return;
            }

            let newId = parseInt(res.data.id);

            // ✅ FIRST TIME FIX (IMPORTANT)
            if(lastNotificationId === 0){
                lastNotificationId = newId;
                console.log('⚡ First load skip (no popup)');
                 playNotificationSound();
                return;
            }

            // ✅ ONLY NEW notification
            if(newId > lastNotificationId){

                lastNotificationId = newId;

                console.log('🔥 NEW NOTIFICATION');

                playNotificationSound();
                showNotification(res.data.title, res.data.body);

                if(typeof loadNotifications === 'function'){
                    loadNotifications();
                }
            }

        })
        .catch(err => console.error('❌ Fetch Error:', err));

    }, 300000000);
}

// ✅ start
$(document).ready(function(){
    console.log('✅ Script Loaded');
    startNotificationListener();
});

</script>
@endpush
