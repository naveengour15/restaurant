<script src="https://www.gstatic.com/firebasejs/10.0.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.0.0/firebase-messaging-compat.js"></script>

<script>
const firebaseConfig = {
    apiKey: "AIzaSyAAsElbnLOf7nLoB0VZElEuPfdeZR476rY",
    authDomain: "restaurants-d5be8.firebaseapp.com",
    projectId: "restaurants-d5be8",
    storageBucket: "restaurants-d5be8.appspot.com",
    messagingSenderId: "631254735209",
    appId: "1:631254735209:web:c296e109589a09dbfbc5f8"
};

// ✅ INIT
firebase.initializeApp(firebaseConfig);
const messaging = firebase.messaging();

// ✅ GLOBAL
window.firebaseToken = null;

// 🔥 STEP 1: Load from localStorage (fast)
if(localStorage.getItem('fcm_token')){
    window.firebaseToken = localStorage.getItem('fcm_token');
    console.log("⚡ Token from storage:", window.firebaseToken);
}

// 🔥 STEP 2: On page load
window.addEventListener('load', function () {

    if (!('Notification' in window)) {
        console.log("❌ Browser not supported");
        return;
    }

    Notification.requestPermission().then((permission) => {

        console.log("Permission:", permission);

        if (permission === 'granted') {

            navigator.serviceWorker.register('/firebase-messaging-sw.js')
            .then(function(registration) {

                console.log("✅ SW Registered");

                return messaging.getToken({
                    vapidKey: "BH4mBBuzkvvxZNp_W9pTioxzvuXS7WzUShHqJRn-f_KENoVeNQJwH5FQKJ8siyOzQwGNHASHr3IIM_hXZYxnfTM", // 🔥 CHANGE THIS
                    serviceWorkerRegistration: registration
                });

            })
            .then(function(token) {

                console.log("🔥 FINAL TOKEN:", token);

                if (token) {

                    // ✅ set global
                    window.firebaseToken = token;

                    // ✅ save in localStorage
                    localStorage.setItem('fcm_token', token);

                    console.log("✅ Firebase Ready");
                    

                } else {
                    console.log("❌ Token null");
                }

            })
            .catch(function(err) {
                console.error("🔥 ERROR:", err);
            });

        } else {
            console.log("❌ Permission denied");
        }

    });

});
</script>