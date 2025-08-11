<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie</title>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
  window.userId = {{ auth()->id() }};
</script>


  </head>
<body class="bg-gray-100">

<div class="flex h-screen  bg-gray-100">

  <!-- Sidebar -->
<aside
  id="sidebar"
  class="fixed inset-y-0 left-0 w-64 bg-white border-r p-4 overflow-y-auto
         transform -translate-x-full sm:translate-x-0 transition-transform duration-300 ease-in-out z-30"
>

  <h2 class="text-lg font-bold mb-4">Utilisateurs</h2>
  <ul class="space-y-2">
    @foreach ($users as $user)
      @php
        $nonLus = \App\Models\Echange::where('from_user_id', $user->id)
                    ->where('to_user_id', auth()->id())
                    ->where('statut', '!=', 'vu')
                    ->count();
      @endphp

      <li>
        <a href="{{ route('messageries.index', ['user_id' => $user->id]) }}"
           class="flex items-center justify-between p-2 rounded hover:bg-gray-100
                  {{ $selectedUserId == $user->id ? 'bg-blue-100' : '' }}">

          {{-- ✅ Avatar + nom --}}
          <div class="flex items-center gap-2">
            <img src="{{ $user->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}"
                 class="w-10 h-10 rounded-full object-cover border"
                 alt="{{ $user->name }}">
            <span class="font-medium text-gray-800">{{ $user->name }}</span>
          </div>

          {{-- ✅ Badge message non lu --}}
          @if ($nonLus > 0)
            <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
              {{ $nonLus }}
            </span>
          @endif
        </a>
      </li>
    @endforeach
  </ul>
</aside>


  <!-- Overlay mobile (cliquable pour fermer sidebar) -->
  <div
    id="overlay"
    class="fixed inset-0 bg-black bg-opacity-25 hidden z-20 sm:hidden"
  ></div>

  <!-- Contenu principal -->
  <main class="flex-1 flex flex-col ml-0 sm:ml-64">

    <!-- Bouton mobile pour toggle sidebar -->
    <button
      id="btn-toggle-sidebar"
      class="sm:hidden fixed top-4 left-4 z-40 bg-white p-2 rounded shadow"
      aria-label="Toggle sidebar"
    >
      ☰
    </button>

    @if ($selectedUserId)
      <header class="flex items-center justify-between gap-4 p-4 border-b sticky top-0 bg-white z-10">
  
  <!-- ← Retour -->
  <a href="{{ route('dashboard') }}"
     class="text-blue-600 font-semibold hover:underline whitespace-nowrap">
    ← Retour
  </a>

  <!-- Titre centré -->
  <h2 class="text-xl font-bold text-center flex-1">
    Conversation avec {{ $users->firstWhere('id', $selectedUserId)->name ?? '...' }}
  </h2>

  <!-- 📞 Appel -->
  <button onclick="startVideoCall({{ $selectedUserId }})"
          class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 whitespace-nowrap">
    📞 Appeler
  </button>

</header>

      </header>
{{-- call --}}
<!-- Dans la vue messagerie -->
{{-- <button onclick="startVideoCall({{ $user->id }})">Appeler</button>

 --}}


      <div id="messages-container" class="flex-1 overflow-y-auto p-1 space-y-4" style="margin-bottom: 40px;">
  @foreach ($echanges as $echange)
    <div class="p-2 rounded-lg
      {{ $echange->from_user_id === auth()->id() ? 'bg-blue-100 text-right ml-auto' : 'bg-white text-left mr-auto' }}"
      style="max-width: 70%;">

      {{-- 👤 Nom de l'émetteur --}}
      <p class="text-sm font-semibold text-gray-600 mb-1">
        {{ $echange->emetteur->name ?? 'Utilisateur inconnu' }}
      </p>

      {{-- ✏️ Texte --}}
      @if ($echange->contenu)
        <p class="text-base text-gray-800 mb-1">{{ $echange->contenu }}</p>
      @endif

      {{-- 📎 Média --}}
      @if ($echange->media)
        @php
          $extension = strtolower(pathinfo($echange->media, PATHINFO_EXTENSION));
        @endphp

        {{-- 📷 Image --}}
        @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
          
          <a href="{{ route('messageries.show', $echange->id) }}"
             class="text-blue-600 text-sm hover:underline"><img src="{{ asset('storage/' . $echange->media) }}"
               class="rounded sm:max-w-[300px] h-auto mb-1"></a>

        {{-- 🎥 Vidéo --}}
        @elseif (in_array($extension, ['mp4', 'mov', 'avi', 'webm']))
          
          <a href="{{ route('messageries.show', $echange->id) }}"
             class="text-blue-600 text-sm hover:underline"><video controls class="rounded max-w-full h-auto mb-1">
            <source src="{{ asset('storage/' . $echange->media) }}" type="video/{{ $extension }}">
          </video></a>

        {{-- 📄 Document (PDF, Word, Excel) --}}
        @elseif (in_array($extension, ['pdf', 'doc', 'docx', 'xls', 'xlsx']))
          <a href="{{ route('messageries.show', $echange->id) }}"
             class="text-blue-600 text-sm hover:underline">📄 Ouvrir le document</a>
        @endif
      @endif

      {{-- 🎧 Audio (hors enregistrement) --}}
      @if ($echange->audio)
        @php
          $audioExt = pathinfo($echange->audio, PATHINFO_EXTENSION);
        @endphp

        @if ($audioExt !== 'webm')
          <audio controls class="w-full mb-1">
            <source src="{{ asset('storage/' . $echange->audio) }}" type="audio/{{ $audioExt }}">
          </audio>
          <a href="{{ route('messageries.show', $echange->id) }}"
             class="text-blue-600 text-sm hover:underline">🎧 Écouter en grand</a>
        @endif
      @endif

      {{-- 🕒 Date et statut --}}
      <span class="text-xs text-gray-500 block mt-1">{{ $echange->created_at->format('d/m H:i') }}</span>

      @if ($echange->from_user_id === auth()->id())
        <span class="text-xs text-blue-500 block">
          {{ $echange->statut === 'vu' ? '✓ Vu' : '✓' }}
        </span>
      @endif

    </div>
  @endforeach
</div>

        
<!-- ✅ Prévisualisation image / vidéo / audio -->
<div id="media-preview-section" class="px-4 pb-2">
  <img id="media-preview-img" src="" alt="Prévisualisation image"
       class="hidden rounded max-w-full h-auto mb-2 border" />

  <video id="media-preview-video" controls
         class="hidden rounded max-w-full h-auto mb-2 border">
    Votre navigateur ne supporte pas la vidéo.
  </video>

  <audio id="audio-preview" controls class="w-full hidden mb-2">
    Votre navigateur ne supporte pas l'audio.
  </audio>
</div>

<!-- ✅ Formulaire AJAX / Fixé en bas -->
<form id="form-message" method="POST" enctype="multipart/form-data"
      class="bg-white pb-1 border-t flex gap-2 items-center fixed bottom-0 right-0 w-full sm:w-4/6 z-20">
  @csrf
  <input type="hidden" name="to_user_id" value="{{ $selectedUserId }}">

  {{-- <input type="text" name="contenu" 
          /> --}}
<textarea name="contenu" id="" cols="10" class="flex-1 border sm:max-w-[800px] rounded px-3 " rows="2" placeholder="Écrire un message..."></textarea>
  <!-- 📷 Upload image/vidéo -->
  <input type="file" name="media" accept="image/*,video/*"
         class="hidden" id="media-input">
  <label for="media-input" class="cursor-pointer px-2 py-1 bg-gray-200 rounded">📷</label>

  <!-- 🎙 Enregistrement audio -->
  <button type="button" id="start-record"
          class="bg-gray-300 hover:bg-gray-400 px-3 py-2 rounded transition-all">🎙</button>
  <input type="file" name="audio" id="audio-input" class="hidden">

  <button type="submit"
          class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Envoyer</button>
</form>

    @else
      <div class="flex-1 flex items-center justify-center text-gray-500 text-xl">
        Sélectionnez un utilisateur à gauche pour afficher la conversation.
      </div>
    @endif

  </main>


  {{-- appel --}}
  <div id="incoming-call" class="fixed bottom-4 right-4 bg-white text-black shadow-lg border rounded-lg p-4 w-72 z-50 hidden">
    <div class="flex items-center mb-3">
      <img id="incoming-avatar" src="" class="w-12 h-12 rounded-full mr-3 border">
      <div>
        <p id="incoming-name" class="font-semibold text-lg"></p>
        <p class="text-sm text-gray-600">Appel entrant...</p>
      </div>
    </div>
    <div class="flex justify-between gap-4">
      <button id="btn-reject" class="bg-gray-300 text-black px-3 py-1 rounded hover:bg-gray-400 w-full">Refuser</button>
      <button id="btn-accept" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 w-full">Accepter</button>
    </div>
  </div>

  <!-- 🔊 Sonnerie -->
  <audio id="ringtone" src="{{ asset('sounds/ringtone.mp3') }}" loop></audio>

  
     
</div>
 @push('scripts')
<script>
  function startVideoCall(userId) {
    window.location.href = `/call/${userId}`;
  }

  const authUserId = {{ auth()->id() }};
  const ringtone = document.getElementById('ringtone');
  const popup = document.getElementById('incoming-call');
  const nameEl = document.getElementById('incoming-name');
  const avatarEl = document.getElementById('incoming-avatar');
  const btnAccept = document.getElementById('btn-accept');
  const btnReject = document.getElementById('btn-reject');
  let fromUserId = null;

  Echo.private('appel.' + authUserId)
    .listen('.AppelSignalEvent', (e) => {
      if (e.signalData.type === 'offer') {
        fromUserId = e.fromUserId;
        nameEl.textContent = e.fromUserName;
        avatarEl.src = e.fromUserAvatar;
        popup.classList.remove('hidden');
        ringtone.play().catch(() => {});
      }
    });

  btnAccept.onclick = () => {
    ringtone.pause();
    popup.classList.add('hidden');
    window.location.href = `/call/${fromUserId}`;
  };
  btnReject.onclick = () => {
    ringtone.pause();
    popup.classList.add('hidden');
  };
</script>
@endpush


{{-- appel --}}
<script>
  function startVideoCall(userId) {
  window.location.href = `/call/${userId}`;
}
</script>

{{-- ✅ Script JS --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const btnToggle = document.getElementById('btn-toggle-sidebar');

  function openSidebar() {
    sidebar.classList.remove('-translate-x-full');
    overlay.classList.remove('hidden');
  }

  function closeSidebar() {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
  }

  btnToggle.addEventListener('click', () => {
    if (sidebar.classList.contains('-translate-x-full')) openSidebar();
    else closeSidebar();
  });

  overlay.addEventListener('click', closeSidebar);

  // ✅ Partie Glisser / Déplacer le bouton
  let isDragging = false;
  let offsetX = 0;
  let offsetY = 0;

  const startDrag = (e) => {
    isDragging = true;

    const rect = btnToggle.getBoundingClientRect();

    offsetX = (e.touches ? e.touches[0].clientX : e.clientX) - rect.left;
    offsetY = (e.touches ? e.touches[0].clientY : e.clientY) - rect.top;

    document.addEventListener('mousemove', onDrag);
    document.addEventListener('mouseup', stopDrag);
    document.addEventListener('touchmove', onDrag);
    document.addEventListener('touchend', stopDrag);
  };

  const onDrag = (e) => {
    if (!isDragging) return;

    const x = (e.touches ? e.touches[0].clientX : e.clientX) - offsetX;
    const y = (e.touches ? e.touches[0].clientY : e.clientY) - offsetY;

    btnToggle.style.left = `${x}px`;
    btnToggle.style.top = `${y}px`;
  };

  const stopDrag = () => {
    isDragging = false;
    document.removeEventListener('mousemove', onDrag);
    document.removeEventListener('mouseup', stopDrag);
    document.removeEventListener('touchmove', onDrag);
    document.removeEventListener('touchend', stopDrag);
  };

  btnToggle.addEventListener('mousedown', startDrag);
  btnToggle.addEventListener('touchstart', startDrag);
});
</script>


<script>
    // Scroll auto
    document.addEventListener('DOMContentLoaded', () => {
  // Toggle sidebar mobile
//   const sidebar = document.getElementById('sidebar');
//   const overlay = document.getElementById('overlay');
//   const btnToggle = document.getElementById('btn-toggle-sidebar');

//   function openSidebar() {
//     sidebar.classList.remove('-translate-x-full');
//     overlay.classList.remove('hidden');
//   }
//   function closeSidebar() {
//     sidebar.classList.add('-translate-x-full');
//     overlay.classList.add('hidden');
//   }

//   btnToggle.addEventListener('click', () => {
//     if (sidebar.classList.contains('-translate-x-full')) openSidebar();
//     else closeSidebar();
//   });

//   overlay.addEventListener('click', closeSidebar);

  // Scroll auto messages
  const messagesContainer = document.getElementById('messages-container');
  if (messagesContainer) {
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
  }

  // Audio recording
  const startBtn = document.getElementById('start-record');
  const audioInput = document.getElementById('audio-input');
  const preview = document.getElementById('audio-preview');
  let mediaRecorder;
  let chunks = [];
  let isRecording = false;

  startBtn.addEventListener('click', async () => {
    if (isRecording) {
      mediaRecorder.stop();
      isRecording = false;
      startBtn.innerText = '🎙';
      startBtn.classList.remove('recording');
    } else {
      try {
        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
        mediaRecorder = new MediaRecorder(stream);
        chunks = [];
        mediaRecorder.start();
        isRecording = true;
        startBtn.innerText = '🔴';
        startBtn.classList.add('recording');

        mediaRecorder.ondataavailable = e => chunks.push(e.data);

        mediaRecorder.onstop = () => {
          const blob = new Blob(chunks, { type: 'audio/webm' });
          const file = new File([blob], 'enregistrement.webm', { type: 'audio/webm' });

          const dt = new DataTransfer();
          dt.items.add(file);
          audioInput.files = dt.files;

          const audioURL = URL.createObjectURL(blob);
          preview.src = audioURL;
          preview.classList.remove('hidden');
        };

      } catch (err) {
        console.error('Erreur micro :', err);
        alert('Erreur lors de l’accès au micro.');
      }
    }
  });

  // AJAX form submit
  const form = document.getElementById('form-message');
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(form);

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value },
        body: formData,
      });

      if (!response.ok) throw new Error('Erreur réseau');

      const data = await response.json();

      if (data.success) {
        // Ajouter message reçu dans le container
        const div = document.createElement('div');
        div.className = `p-2 rounded-lg bg-blue-100 text-right ml-auto`;
        div.style.maxWidth = '70%';

        let contentHTML = `<p class="text-sm font-semibold text-gray-600 mb-1">Moi</p>`;

        if (data.contenu) {
          contentHTML += `<p class="text-base text-gray-800 mb-1">${data.contenu}</p>`;
        }

        if (data.media) {
          const ext = data.media.split('.').pop().toLowerCase();
          if (['jpg','jpeg','png','gif'].includes(ext)) {
            contentHTML += `<img src="/storage/${data.media}" class="rounded max-w-full h-auto mb-1">`;
          } else if (['mp4','mov','avi'].includes(ext)) {
            contentHTML += `<video controls class="rounded max-w-full h-auto mb-1"><source src="/storage/${data.media}" type="video/${ext}">Votre navigateur ne supporte pas la vidéo.</video>`;
          }
        }

        if (data.audio) {
          contentHTML += `<audio controls class="w-full"><source src="/storage/${data.audio}" type="audio/webm">Votre navigateur ne supporte pas l'audio.</audio>`;
        }

        contentHTML += `<span class="text-xs text-gray-500">${new Date(data.created_at).toLocaleString('fr-FR', { day:'2-digit', month:'2-digit', hour:'2-digit', minute:'2-digit' })}</span>`;

        div.innerHTML = contentHTML;

        messagesContainer.appendChild(div);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        // Reset form
        form.reset();
        preview.src = '';
        preview.classList.add('hidden');
      } else {
        alert('Erreur lors de l’envoi');
      }
    } catch (err) {
      console.error(err);
      alert('Erreur lors de l’envoi');
    }
  });

});

</script>

{{-- ✅ Styles animation micro --}}
<style>
    .recording {
        background-color: #dc2626 !important;
        color: white;
        animation: pulse 1s infinite;
    }

    @keyframes pulse {
        0%   { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.6); }
        70%  { box-shadow: 0 0 0 10px rgba(220, 38, 38, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
    }
</style>


</body>
</html>
