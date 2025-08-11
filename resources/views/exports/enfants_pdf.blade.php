<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des enfants (PDF)</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f3f3f3; }
    </style>
</head>
<body>
    <h2>Liste des enfants filtrés</h2>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Sexe</th>
                <th>Âge</th>
                <th>Classe</th>
                <th>Téléphone</th>
                <th>Catégorie</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($enfants as $enfant)
                <tr>
                    <td>{{ $enfant->nom }}</td>
                    <td>{{ $enfant->prenom }}</td>
                    <td>{{ $enfant->sexe }}</td>
                    <td>{{ $enfant->age }}</td>
                    <td>{{ $enfant->classe }}</td>
                    <td>{{ $enfant->phone }}</td>
                    <td>{{ $enfant->categorie->nom ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
