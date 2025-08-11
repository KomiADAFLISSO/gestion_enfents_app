<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('Gestion des enfants') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Alpine.js pour le menu mobile -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">

<div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

    <!-- Mobile Sidebar backdrop -->
    <div x-show="sidebarOpen" class="xl:hidden fixed inset-0 z-30 bg-black bg-opacity-50" @click="sidebarOpen = false"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed z-40 inset-y-0 left-0 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-0 flex flex-col justify-between p-4">
        <div>
            <h2 class="text-2xl font-bold mb-6 text-green-600">{{ config('app.name', 'Gestion des enfants') }}</h2>

            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-md hover:bg-green-100 text-gray-700 font-medium">
                    🏠 Tableau de bord
                </a>
                <a href="{{ route('enfants.index') }}" class="block px-4 py-2 rounded-md hover:bg-green-100 text-gray-700 font-medium">
                    👶 Enfants
                </a>
                <a href="{{ route('enfants.filtrer') }}" class="block px-4 py-2 rounded-md hover:bg-green-100 text-gray-700 font-medium">
                    🗂️ Filtrer
                </a>
                <a href="{{ route('categories.index') }}" class="block px-4 py-2 rounded-md hover:bg-green-100 text-gray-700 font-medium">
                    🗂️ Catégories
                </a>
                <a href="{{ route('messageries.index') }}" class="block px-4 py-2 rounded-md hover:bg-green-100 text-gray-700 font-medium">
                    🗂️ Messages
                </a>
                {{-- <a href="{{ route('discutions.index') }}" class="block px-4 py-2 rounded-md hover:bg-green-100 text-gray-700 font-medium">
                    🗂️ Discution
                </a> --}}
            </nav>
        </div>

        <!-- Déconnexion -->
        <div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 rounded-md bg-red-100 hover:bg-red-200 text-red-700 font-semibold">
                    🔒 Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col w-0">

        <!-- Navbar -->
        <header class="bg-white shadow px-4 py-4 flex items-center justify-between md:px-8 relative">

            <!-- Mobile toggle -->
            <button @click="sidebarOpen = !sidebarOpen" class="md:hidden text-gray-700 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            <!-- Titre -->
            <h2 class="text-2xl font-bold mb-0 text-black">{{ config('app.name', 'Gestion des enfants') }}</h2>

            <!-- Utilisateur connecté -->
            <div class="relative" x-data="{ open: false }">
                @if(Auth::user()->photo)
                     <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Photo de profil" class="w-10 h-10 rounded-full">
                @else
                 @php
                    $user = Auth::user();
                    $initials = strtoupper(substr($user->prenom ?? $user->name, 0, 1) . substr($user->nom ?? '', 0, 1));
                @endphp

                <!-- Avatar (initiales) -->
                <button @click="open = !open"
                        class="w-10 h-10 rounded-full bg-green-600 text-white font-bold flex items-center justify-center focus:outline-none">
                    {{ $initials }}
                </button>

                <!-- Dropdown -->
                <div x-show="open" @click.away="open = false"
                     class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 z-50">
                    <a href="{{ route('profile.edit') }}"
                       class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                        ✏️ Modifier profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-100">
                            🔒 Déconnexion
                        </button>
                    </form>
                </div>   
                @endif
                
            </div>

        </header>

        <!-- Contenu principal -->
        <main class="flex-1 sm:p-6 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>
</div>

</body>
</html>
