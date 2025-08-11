<x-layouts.app>
<div class="max-w-4xl mx-auto p-6 bg-white rounded-2xl shadow">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-700">Liste des catégories</h1>
        <div class="space-x-3">
            <a href="{{ route('categories.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white font-semibold  py-2 rounded-xl transition">
                + Ajouter
            </a>
            {{-- <a href="{{ route('enfants.index') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-xl transition">
                Voir les enfants
            </a> --}}
        </div>
    </div>

    <table class="min-w-full border rounded-xl overflow-hidden shadow-sm">
        <thead class="bg-gray-100 text-left text-gray-600">
            <tr>
                <th class="px-4 py-2 border">Nom</th>
                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach ($categories as $cat)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border">{{ $cat->nom }}</td>
                    <td class="px-4 py-2 border flex items-center space-x-3">
                        <a href="{{ route('categories.edit', $cat->id) }}"
                           class="text-indigo-600 hover:text-indigo-800 font-medium">
                            ✏️ Modifier
                        </a>
                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST"
                              onsubmit="return confirm('Supprimer cette catégorie ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-red-600 hover:text-red-800 font-medium">
                                🗑 Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-layouts.app>