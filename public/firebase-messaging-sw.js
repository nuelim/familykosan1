importScripts('https://www.gstatic.com/firebasejs/7.23.0/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/7.23.0/firebase-messaging.js');

// Konfigurasi Firebase
firebase.initializeApp({
  apiKey: "AIzaSyBusFlAp2ReDK-KGBqydb_9vpZdmM7jDZg",
  authDomain: "tes-push-90913.firebaseapp.com",
  projectId: "tes-push-90913",
  storageBucket: "tes-push-90913.firebaseapp.com",
  messagingSenderId: "159888530881",
  appId: "1:159888530881:web:78dad6f37974fff3d52340",
  measurementId: "G-4NCJPP2H29"
});

// Inisialisasi Firebase Messaging
const messaging = firebase.messaging();

// Listener untuk background messages
messaging.setBackgroundMessageHandler(function (payload) {
  const notificationTitle = payload.notification.title;
  const notificationOptions = {
    body: payload.notification.body,
    icon: payload.notification.icon,
  };

  return self.registration.showNotification(notificationTitle, notificationOptions);
});
