<x-layouts.app>
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow-md">
        <h2 class="text-2xl font-bold mb-8 text-center text-gray-800">👶 Ajouter un enfant</h2>

        <form action="{{ route('enfants.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            @csrf

            {{-- Nom --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Nom</label>
                <input type="text" name="nom" value="{{ old('nom') }}" required
                    class="mt-1 w-full border-gray-300 rounded-lg shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Prénom --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Prénom</label>
                <input type="text" name="prenom" value="{{ old('prenom') }}" required
                    class="mt-1 w-full border-gray-300 rounded-lg shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Âge --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Âge</label>
                <input type="number" name="age" value="{{ old('age') }}" required
                    class="mt-1 w-full border-gray-300 rounded-lg shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Téléphone --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                    class="mt-1 w-full border-gray-300 rounded-lg shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Sexe --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Sexe</label>
                <select name="sexe" required
                    class="mt-1 w-full border-gray-300 rounded-lg shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Choisir --</option>
                    <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>M</option>
                    <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>F</option>
                </select>
            </div>

            {{-- Classe --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Classe</label>
                <input type="text" name="classe" value="{{ old('classe') }}" required
                    class="mt-1 w-full border-gray-300 rounded-lg shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Catégorie (occupe toute la ligne) --}}
            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                <select name="categorie_id" required
                    class="mt-1 w-full border-gray-300 rounded-lg shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Choisir --</option>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Bouton d'enregistrement (centré et sur toute la ligne) --}}
            <div class="md:col-span-3 text-right">
                <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 shadow">
                    💾 Enregistrer
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
