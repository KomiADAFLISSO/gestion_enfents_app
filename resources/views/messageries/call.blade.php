<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Appel vidéo avec {{ $user->name }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
    video {
      border-radius: 0.75rem;
      background: #000;
      object-fit: cover;
    }
    

    .bubble-video {
      cursor: grab;
      width: 180px;
      height: 135px;
      bottom: 5.5rem;
      right: 1rem;
      border-width: 2px;
      border-color: rgba(156, 163, 175, 0.5);
      box-shadow: 0 4px 6px rgb(0 0 0 / 0.5);
      border-radius: 0.75rem;
      overflow: hidden;
      position: absolute;
      background-color: #111827;
    }
    #call-controls {
      flex-direction: row;
      gap: 1.25rem;
      padding: 0 1rem;
    }
    @media (min-width: 768px) {
      .bubble-video {
        width: 220px;
        height: 165px;
        bottom: 6rem;
        right: 2rem;
      }
      #call-controls {
        gap: 2.5rem;
        padding: 0 2rem;
      }
    }
    header {
      height: 4rem;
      padding-top: 0;
    }
    main {
      padding-top: 4rem;
      padding-bottom: 0;
    }
  </style>
</head>
<body class="bg-gray-900 text-white h-screen overflow-hidden select-none">

  <!-- Barre supérieure -->
  <header
    class="fixed top-0 inset-x-0 bg-gray-800 flex items-center px-2 shadow z-40 justify-between"
    style="height:4rem"
  >
    <div class="flex items-center gap-3">
      <button onclick="endCall()" aria-label="Terminer l'appel" class="text-2xl hover:text-red-500 transition">←</button>
      <img
        src="{{ $user->photo ? asset('storage/'.$user->photo) : 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}"
        alt="Avatar de {{ $user->name }}"
        class="w-10 h-10 rounded-full object-cover border-2 border-gray-600"
        loading="lazy"
      />
      <div>
        <h1 class="font-semibold text-lg leading-none">{{ $user->name }}</h1>
        <p id="user-status-{{ $user->id }}" class="text-sm text-gray-400 leading-tight">Hors ligne</p>
      </div>
    </div>

    <div class="flex items-center gap-3 text-sm">
      <span id="call-timer" class="font-mono tracking-widest">00:00</span>
      <span
        id="connection-indicator"
        class="w-3 h-3 rounded-full bg-gray-400 inline-block border-2 border-gray-700"
        aria-label="Statut de connexion"
      ></span>
    </div>
  </header>

  <!-- Vidéos -->
  <main class="h-full flex items-center justify-center relative">
    <!-- Vidéo distante -->
    <video
      id="remoteVideo"
      autoplay
      playsinline
      class="w-full h-full object-cover absolute top-0 left-0"
    ></video>

    <!-- Vidéo locale -->
    <div class="bubble-video">
      <video
        id="localVideo"
        autoplay
        muted
        playsinline
        class="w-full h-full object-cover rounded-lg"
      ></video>
    </div>
  </main>

  <!-- Contrôles appel -->
  <div
    id="call-controls"
    class="fixed bottom-0 inset-x-0 h-10 bg-gray-800 flex items-center justify-center z-40 shadow-t"
  >
    <button
      onclick="toggleMic()"
      id="btn-mic"
      aria-label="Activer/Désactiver microphone"
      class="text-2xl hover:text-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 rounded"
    >🎤</button>

    <button
      onclick="endCall()"
      aria-label="Terminer l'appel"
      class="text-3xl text-red-500 hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-red-600 rounded"
    >📞</button>

    <button
      onclick="toggleCamera()"
      id="btn-camera"
      aria-label="Activer/Désactiver caméra"
      class="text-2xl hover:text-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400 rounded"
    >📷</button>
  </div>

  <script>
    let localStream, peerConnection;
    const servers = { iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] };
    const micBtn = document.getElementById('btn-mic');
    const camBtn = document.getElementById('btn-camera');
    const indicator = document.getElementById('connection-indicator');
    const timerEl = document.getElementById('call-timer');
    const statusEl = document.getElementById('user-status-{{ $user->id }}');
    let seconds = 0, timer;
    const outgoingRingtone = new Audio("{{ asset('sounds/dial.mp3') }}");
    outgoingRingtone.loop = true;

    async function setupCall() {
      try {
        localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
        document.getElementById('localVideo').srcObject = localStream;

        peerConnection = new RTCPeerConnection(servers);
        localStream.getTracks().forEach(track => peerConnection.addTrack(track, localStream));

        peerConnection.ontrack = e => {
          document.getElementById('remoteVideo').srcObject = e.streams[0];
        };

        peerConnection.onconnectionstatechange = () => {
          switch (peerConnection.connectionState) {
            case 'connected':
              indicator.className = 'w-3 h-3 rounded-full bg-green-500 inline-block border-2 border-gray-700';
              statusEl.textContent = 'En ligne';
              statusEl.className = 'text-sm text-green-400 leading-tight';
              outgoingRingtone.pause();
              break;
            case 'connecting':
              indicator.className = 'w-3 h-3 rounded-full bg-yellow-400 inline-block border-2 border-gray-700';
              statusEl.textContent = 'Connexion...';
              statusEl.className = 'text-sm text-yellow-400 leading-tight';
              break;
            case 'disconnected':
            case 'failed':
            case 'closed':
              indicator.className = 'w-3 h-3 rounded-full bg-red-500 inline-block border-2 border-gray-700';
              statusEl.textContent = 'Hors ligne';
              statusEl.className = 'text-sm text-red-500 leading-tight';
              outgoingRingtone.pause();
              break;
          }
        };

        startTimer();
        outgoingRingtone.play().catch(() => {});

      } catch (err) {
        console.error(err);
        alert("Erreur caméra/micro : " + err.message);
      }
    }

    function endCall() {
      peerConnection?.close();
      localStream?.getTracks().forEach(t => t.stop());
      stopTimer();
      outgoingRingtone.pause();
      window.location.href = "{{ route('messageries.index', ['user_id'=>$user->id]) }}";
    }

    function toggleMic() {
      const audioTrack = localStream?.getAudioTracks()[0];
      if (audioTrack) {
        audioTrack.enabled = !audioTrack.enabled;
        micBtn.textContent = audioTrack.enabled ? '🎤' : '🔇';
      }
    }

    function toggleCamera() {
      const videoTrack = localStream?.getVideoTracks()[0];
      if (videoTrack) {
        videoTrack.enabled = !videoTrack.enabled;
        camBtn.textContent = videoTrack.enabled ? '📷' : '🚫';
      }
    }

    function startTimer() {
      timer = setInterval(() => {
        seconds++;
        const min = String(Math.floor(seconds / 60)).padStart(2, '0');
        const sec = String(seconds % 60).padStart(2, '0');
        timerEl.textContent = `${min}:${sec}`;
      }, 1000);
    }

    function stopTimer() {
      clearInterval(timer);
    }

    window.addEventListener('DOMContentLoaded', setupCall);
    let bubble = document.querySelector('.bubble-video');
let isDragging = false;
let offsetX = 0, offsetY = 0;

function onMove(x, y) {
  bubble.style.left = `${x - offsetX}px`;
  bubble.style.top = `${y - offsetY}px`;
  bubble.style.bottom = 'auto';
  bubble.style.right = 'auto';
}

// 👆 Tactile
bubble.addEventListener('touchstart', function (e) {
  isDragging = true;
  const rect = bubble.getBoundingClientRect();
  offsetX = e.touches[0].clientX - rect.left;
  offsetY = e.touches[0].clientY - rect.top;
}, { passive: true });

document.addEventListener('touchmove', function (e) {
  if (!isDragging) return;
  onMove(e.touches[0].clientX, e.touches[0].clientY);
}, { passive: true });

document.addEventListener('touchend', () => isDragging = false);

// 🖱 Souris
bubble.addEventListener('mousedown', function (e) {
  isDragging = true;
  const rect = bubble.getBoundingClientRect();
  offsetX = e.clientX - rect.left;
  offsetY = e.clientY - rect.top;
});

document.addEventListener('mousemove', function (e) {
  if (!isDragging) return;
  onMove(e.clientX, e.clientY);
});

document.addEventListener('mouseup', () => isDragging = false);

  </script>

</body>
</html>
