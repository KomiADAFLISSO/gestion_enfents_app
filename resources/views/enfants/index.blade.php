
<x-layouts.app>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Liste des enfants</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans text-gray-800 p-1 sm:p-6">

    <div class="w-auto mx-auto p-1 sm:p-6 bg-white rounded-1 sm:rounded-2xl shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Liste des enfants</h1>
            <div class="space-x-3">
                
                <a href="{{ route('enfants.create') }}" 
               class="bg-green-600 hover:bg-green-700 text-white font-semibold p-2 rounded-xl transition">
                + Enfant
            </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-100 text-left text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="border px-4 py-2">Nom</th>
                        <th class="border px-4 py-2">Prénom</th>
                        <th class="border px-4 py-2">Sexe</th>
                        <th class="border px-4 py-2">Âge</th>
                        <th class="border px-4 py-2">Téléphone</th>
                        <th class="border px-4 py-2">Classe</th>
                        <th class="border px-4 py-2">Catégorie</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($enfants as $e)
                        <tr class="hover:bg-gray-50">
                            <td class="border  px-4 py-2">{{ $e->nom }}</td>
                            <td class="border px-4 py-2">{{ $e->prenom }}</td>
                            <td class="border px-4 py-2">{{ $e->sexe }}</td>
                            <td class="border px-4 py-2">{{ $e->age }}</td>
                            <td class="border px-4 py-2">{{ $e->phone }}</td>
                            <td class="border px-4 py-2">{{ $e->classe }}</td>
                            <td class="border px-4 py-2">{{ $e->categorie->nom ?? '-' }}</td>
                            <td class="center  px-4 py-2 flex gap-5">
                                <a href="{{ route('enfants.edit', $e->id) }}" class="text-blue-600 hover:underline">Modifier</a>
                                <form action="{{ route('enfants.destroy', $e->id) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
</x-layouts.app>