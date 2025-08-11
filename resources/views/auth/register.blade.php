<x-guest-layout>
    <div class="max-w-md mx-auto mt-8 p-6 bg-white shadow-md rounded-xl">
        <h1 class="text-2xl font-bold text-center mb-6">Créer un nouveau compte</h1>

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf
<!-- Zone de prévisualisation -->
                <div class="mt-4">
                    <img id="photoPreview" src="#" alt="Aperçu de la photo" class="hidden w-32 h-32 rounded-full object-cover mx-auto shadow-md" />
                </div>
            <!-- Nom -->
            <div class="mb-4">
                <label for="name" class="block font-medium">Nom :</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200" />
                @error('name')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block font-medium">Email :</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200" />
                @error('email')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Mot de passe -->
            <div class="mb-4">
                <label for="password" class="block font-medium">Mot de passe :</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200" />
                @error('password')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirmation mot de passe -->
            <div class="mb-4">
                <label for="password_confirmation" class="block font-medium">Confirmer le mot de passe :</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200" />
            </div>

            <!-- Photo de profil -->
            <div class="mb-4">
                <label for="photo" class="block font-medium">Photo de profil :</label>
                <input id="photo" type="file" name="photo" accept="image/*"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200" onchange="previewPhoto(event)" />
                @error('photo')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror

                
            </div>

            <div class="mt-6">
                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                    S'inscrire
                </button>
            </div>
        </form>
    </div>

    <!-- Script pour afficher la prévisualisation de la photo -->
    <script>
        function previewPhoto(event) {
            const input = event.target;
            const preview = document.getElementById('photoPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-guest-layout>
