<x-layouts.app>
    <div class="w-auto">
        {{-- Titre --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">🔎 Filtrer les enfants</h1>
        </div>

        {{-- Formulaire de filtre --}}
        <form method="GET" action="{{ route('enfants.filtrer') }}"
              class="bg-white p-6 rounded-xl shadow mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                <select name="categorie" class="w-full mt-1 p-2 border rounded-lg">
                    <option value="">-- Toutes --</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}" {{ request('categorie') == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Classe</label>
                <input type="text" name="classe" value="{{ request('classe') }}"
                       class="w-full mt-1 p-2 border rounded-lg" placeholder="Classe" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Sexe</label>
                <select name="sexe" class="w-full mt-1 p-2 border rounded-lg">
                    <option value="">-- Tous --</option>
                    <option value="M" {{ request('sexe') == 'M' ? 'selected' : '' }}>M</option>
                    <option value="F" {{ request('sexe') == 'F' ? 'selected' : '' }}>F</option>
                </select>
            </div>
            <div class="md:col-span-3 text-right mt-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    🔍 Appliquer les filtres
                </button>
            </div>
        </form>

        {{-- Export PDF --}}
        <div class="mb-4">
            <a href="{{ route('enfants.filtrer.pdf', request()->all()) }}"
               class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow">
                📄 Exporter en PDF
            </a>
        </div>

        {{-- Résultats --}}
        <div class="bg-white rounded-xl shadow overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left border">Nom</th>
                        <th class="px-4 py-3 text-left border">Prénom</th>
                        <th class="px-4 py-3 text-left border">Sexe</th>
                        <th class="px-4 py-3 text-left border">Âge</th>
                        <th class="px-4 py-3 text-left border">Classe</th>
                        <th class="px-4 py-3 text-left border">Téléphone</th>
                        <th class="px-4 py-3 text-left border">Catégorie</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($enfants as $enfant)
                        <tr>
                            <td class="px-4 py-2 border">{{ $enfant->nom }}</td>
                            <td class="px-4 py-2 border">{{ $enfant->prenom }}</td>
                            <td class="px-4 py-2 border">{{ $enfant->sexe }}</td>
                            <td class="px-4 py-2 border">{{ $enfant->age }}</td>
                            <td class="px-4 py-2 border">{{ $enfant->classe }}</td>
                            <td class="px-4 py-2 border">{{ $enfant->phone }}</td>
                            <td class="px-4 py-2 border">{{ $enfant->categorie->nom ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">Aucun résultat trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
