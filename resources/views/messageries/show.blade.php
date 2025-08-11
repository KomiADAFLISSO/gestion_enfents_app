<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Détail du média</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<!-- ✅ Navbar fixe -->
<header class="fixed top-0 left-0 w-full bg-white border-b shadow z-50">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="{{ url()->previous() }}"
       class="text-blue-600 font-semibold hover:underline">
      ← Retour
    </a>
    <h1 class="text-lg font-bold text-gray-800">Détail du média</h1>
    <span></span> {{-- Pour équilibrer le flex --}}
  </div>
</header>

<!-- ✅ Contenu avec marge haute -->
<div class="sm:max-w-7xl mx-auto sm:px-4 pt-20 pb-8 flex flex-col md:flex-row sm:gap-6">

  <!-- ✅ Zone principale 3/4 -->
  <div class="md:w-3/4 w-full bg-white rounded shadow sm:p-6">
    @php
      $media = $echange->media ?? $echange->audio;
      $extension = strtolower(pathinfo($media, PATHINFO_EXTENSION));
      $typeMedia = match (true) {
          in_array($extension, ['jpg', 'jpeg', 'png', 'gif']) => 'image',
          in_array($extension, ['mp4', 'mov', 'avi', 'webm']) => 'video',
          $extension === 'pdf' => 'pdf',
          default => 'autre',
      };
    @endphp

    <div class="overflow-hidden rounded shadow sm:p-4 sm:max-h-[calc(100vh-160px)] overflow-y-auto">
      @if (!$media)
        <p class="text-red-500">Aucun fichier à afficher.</p>
      @else
        @if ($typeMedia === 'image')
          <img src="{{ asset('storage/' . $media) }}"
               class="rounded w-full sm:max-h-[calc(100vh-220px)] object-contain mb-4" />
        
        @elseif ($typeMedia === 'video')
          <video controls
                 class="w-full rounded mb-4 sm:max-h-[calc(100vh-220px)] object-contain">
            <source src="{{ asset('storage/' . $media) }}" type="video/{{ $extension }}" />
          </video>

        @elseif ($typeMedia === 'pdf')
          <embed src="{{ asset('storage/' . $media) }}"
                 type="application/pdf"
                 class="w-full rounded mb-4"
                 style="height: calc(100vh - 220px);" />

        @else
          <p class="text-gray-600">
            Fichier non pris en charge.
            <a href="{{ asset('storage/' . $media) }}"
               class="underline text-blue-600" target="_blank" rel="noopener noreferrer">
              Télécharger
            </a>
          </p>
        @endif
      @endif
    </div>

    <div class="mt-4 text-sm text-gray-600">
      Envoyé par : <strong>{{ $echange->emetteur->name }}</strong><br />
      Le : {{ $echange->created_at->format('d/m/Y à H:i') }}
    </div>
  </div>

  <!-- ✅ Sidebar 1/4 -->
  <div class="md:w-1/4 w-full bg-white rounded shadow p-4 max-h-[calc(100vh-160px)] overflow-y-auto">
    <h3 class="text-md font-semibold mb-3">
      Autres {{ $typeMedia === 'image' ? 'photos' : ($typeMedia === 'video' ? 'vidéos' : 'fichiers') }}
      de {{ $echange->emetteur->name }}
    </h3>

    @php
      $autres = \App\Models\Echange::where('from_user_id', $echange->from_user_id)
          ->where('id', '!=', $echange->id)
          ->latest()
          ->get()
          ->filter(function($item) use ($typeMedia) {
              $ext = strtolower(pathinfo($item->media ?? '', PATHINFO_EXTENSION));
              return match ($typeMedia) {
                  'image' => in_array($ext, ['jpg', 'jpeg', 'png', 'gif']),
                  'video' => in_array($ext, ['mp4', 'mov', 'avi', 'webm']),
                  default => false,
              };
          });
    @endphp

    @forelse ($autres as $autre)
      @php
        $autreExt = pathinfo($autre->media ?? '', PATHINFO_EXTENSION);
        $autreFile = $autre->media ?? '';
      @endphp

      <a href="{{ route('messageries.show', ['echange' => $autre->id]) }}" class="flex gap-3 mb-4 group hover:bg-gray-100 p-2 rounded transition">
        @if ($typeMedia === 'image')
          <img src="{{ asset('storage/' . $autreFile) }}" alt="Miniature image" class="w-24 h-16 object-cover rounded" />
        @elseif ($typeMedia === 'video')
          <video class="w-24 h-16 object-cover rounded" muted preload="metadata">
            <source src="{{ asset('storage/' . $autreFile) }}" type="video/{{ $autreExt }}" />
          </video>
        @endif

        <div class="flex flex-col justify-center">
          <p class="text-sm text-gray-900 truncate max-w-[120px]">Envoyé le {{ $autre->created_at->format('d/m/Y H:i') }}</p>
        </div>
      </a>
    @empty
      <p class="text-gray-400 text-sm">Aucun autre fichier trouvé.</p>
    @endforelse
  </div>
</div>

</body>
</html>
