importScripts('https://www.gstatic.com/firebasejs/10.0.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.0.0/firebase-messaging-compat.js');

firebase.initializeApp({
    apiKey: "AIzaSyAAsElbnLOf7nLoB0VZElEuPfdeZR476rY",
    authDomain: "restaurants-d5be8.firebaseapp.com",
    projectId: "restaurants-d5be8",
    messagingSenderId: "631254735209",
    appId: "1:631254735209:web:c296e109589a09dbfbc5f8"
});

const messaging = firebase.messaging();

// 🔥 BACKGROUND NOTIFICATION HANDLE
messaging.onBackgroundMessage(function(payload) {

    console.log("🔥 Background Message:", payload);

    self.registration.showNotification(payload.notification.title, {
        body: payload.notification.body,
        icon: '/logo.png'
    });

});