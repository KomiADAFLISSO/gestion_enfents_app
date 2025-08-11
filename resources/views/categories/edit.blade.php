<x-layouts.app>
    <div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">✏️ Modifier une catégorie</h2>

        <form action="{{ route('categories.update', $categorie->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nom" class="block text-sm font-medium text-gray-600 mb-1">Nom de la catégorie</label>
                <input type="text" id="nom" name="nom"
                       value="{{ old('nom', $categorie->nom) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                       required>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded-lg transition">
                    💾 Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
