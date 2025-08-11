import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
    forceTLS: true,
    encrypted: true
});

// 🔔 Sonnerie d’appel entrant
let ringtone = new Audio('/audio/ringtone.mp3');
ringtone.loop = true;

// 📞 Écoute des appels entrants
window.Echo.private(`appel.${userId}`) // userId = ID connecté (disponible dans Blade via JS)
    .listen('.AppelSignalEvent', (e) => {
        if (e.signalData.type === 'offer') {
            // Affiche pop-up + joue la sonnerie
            showIncomingCallPopup(e.fromUserId, e.fromUserName);
            ringtone.play();
        }
    });

// 🔔 Pop-up HTML dynamique
function showIncomingCallPopup(fromUserId, fromUserName) {
    const popup = document.createElement('div');
    popup.id = 'incoming-call-popup';
    popup.className = 'fixed inset-0 bg-black bg-opacity-70 flex flex-col items-center justify-center z-50 text-white p-6';

    popup.innerHTML = `
      <div class="bg-white text-black rounded-lg p-6 shadow-lg w-full max-w-sm text-center">
        <p class="text-xl font-semibold mb-4">📞 Appel entrant de ${fromUserName}</p>
        <div class="flex justify-center gap-6">
          <button onclick="acceptCall(${fromUserId})"
                  class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">✅ Accepter</button>
          <button onclick="rejectCall()"
                  class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">❌ Rejeter</button>
        </div>
      </div>
    `;

    document.body.appendChild(popup);
}

// ✅ Actions boutons
window.acceptCall = function (callerId) {
    ringtone.pause();
    ringtone.currentTime = 0;
    document.getElementById('incoming-call-popup')?.remove();
    window.location.href = `/call/${callerId}`;
};

window.rejectCall = function () {
    ringtone.pause();
    ringtone.currentTime = 0;
    document.getElementById('incoming-call-popup')?.remove();
};
