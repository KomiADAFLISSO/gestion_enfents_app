<x-layouts.app>
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow-md">
        <h2 class="text-2xl font-semibold text-center text-gray-800 mb-6">Modifier un enfant</h2>

        <form action="{{ route('enfants.update', $enfant->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700">Nom:</label>
                <input type="text" name="nom" value="{{ old('nom', $enfant->nom) }}" required
                       class="w-full mt-1 p-2 border rounded-md focus:ring focus:ring-green-300">
            </div>

            <div>
                <label class="block text-gray-700">Prénom:</label>
                <input type="text" name="prenom" value="{{ old('prenom', $enfant->prenom) }}" required
                       class="w-full mt-1 p-2 border rounded-md focus:ring focus:ring-green-300">
            </div>

            <div>
                <label class="block text-gray-700">Âge:</label>
                <input type="number" name="age" value="{{ old('age', $enfant->age) }}" required
                       class="w-full mt-1 p-2 border rounded-md focus:ring focus:ring-green-300">
            </div>

            <div>
                <label class="block text-gray-700">Téléphone:</label>
                <input type="text" name="phone" value="{{ old('phone', $enfant->phone) }}" required
                       class="w-full mt-1 p-2 border rounded-md focus:ring focus:ring-green-300">
            </div>

            <div>
                <label class="block text-gray-700">Sexe:</label>
                <select name="sexe" required
                        class="w-full mt-1 p-2 border rounded-md focus:ring focus:ring-green-300">
                    <option value="M" {{ old('sexe', $enfant->sexe) == 'G' ? 'selected' : '' }}>M</option>
                    <option value="F" {{ old('sexe', $enfant->sexe) == 'F' ? 'selected' : '' }}>F</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-700">Classe:</label>
                <input type="text" name="classe" value="{{ old('classe', $enfant->classe) }}" required
                       class="w-full mt-1 p-2 border rounded-md focus:ring focus:ring-green-300">
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700">Catégorie:</label>
                <select name="categorie_id" required
                        class="w-full mt-1 p-2 border rounded-md focus:ring focus:ring-green-300">
                    <option value="">-- Choisir --</option>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}" {{ old('categorie_id', $enfant->categorie_id) == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex justify-end">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-md shadow">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
