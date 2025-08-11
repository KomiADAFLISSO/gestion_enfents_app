<?php

namespace App\Http\Controllers;
use App\Models\Enfant;
use App\Models\Messagerie;
use App\Models\Categorie;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $enfants = Enfant::with('categorie')->get();
        $categories = Categorie::all();

        // Statistiques globales
        $stats = [
            'total' => Enfant::count(),
            'M' => Enfant::where('sexe', 'M')->count(),
            'F' => Enfant::where('sexe', 'F')->count(),
        ];

        // Données pour les graphiques
        $graphData = [
            'parClasse' => $enfants->groupBy('classe')->map->count()->toArray(),
            'parCategorie' => $enfants->groupBy(fn($e) => $e->categorie->nom ?? 'Non défini')->map->count()->toArray(),
            'parSexe' => $enfants->groupBy('sexe')->map->count()->toArray(),
        ];

        return view('dashboard.index', compact('stats', 'categories', 'enfants', 'graphData'));
    }
}
