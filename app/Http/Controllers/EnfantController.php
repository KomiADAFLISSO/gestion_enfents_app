<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Enfant;
use App\Models\Categorie;
use Barryvdh\DomPDF\Facade\Pdf;


class EnfantController extends Controller
{
    // public function index()
    // {
    //     $enfants = Enfant::with('categorie')->get();
    //     return view('enfants.index', compact('enfants'));
    // }

    public function create()
    {
        $categories = Categorie::all();
        return view('enfants.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'age' => 'required|integer',
            'phone' => 'required',
            'sexe' => 'required|in:M,F',
            'classe' => 'required',
            'categorie_id' => 'required|exists:categories,id',
        ]);

        Enfant::create($validated);
        return redirect()->route('enfants.index')->with('success', 'Enfant ajouté.');
    }

    public function edit(Enfant $enfant)
    {
        $categories = Categorie::all();
        return view('enfants.edit', compact('enfant', 'categories'));
    }

    public function update(Request $request, Enfant $enfant)
    {
        $validated = $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'age' => 'required|integer',
            'phone' => 'required',
            'sexe' => 'required|in:M,F',
            'classe' => 'required',
            'categorie_id' => 'required|exists:categories,id',
        ]);

        $enfant->update($validated);
        return redirect()->route('enfants.index')->with('success', 'Enfant modifié.');
    }

    public function destroy(Enfant $enfant)
    {
        $enfant->delete();
        return redirect()->route('enfants.index')->with('success', 'Enfant supprimé.');
    }
    public function index()
{
    $enfants = Enfant::with('categorie')->get();
    $categories = Categorie::all();

    return view('enfants.index', compact('enfants', 'categories'));
}

public function filtrer(Request $request)
{
    $query = Enfant::query()->with('categorie');

    if ($request->filled('categorie')) {
        $query->where('categorie_id', $request->categorie);
    }
    if ($request->filled('classe')) {
        $query->where('classe', 'like', '%' . $request->classe . '%');
    }
    if ($request->filled('sexe')) {
        $query->where('sexe', $request->sexe);
    }

    $enfants = $query->get();
    $categories = Categorie::all();

    return view('enfants.filtrer', compact('enfants', 'categories'));
}

public function filtrerPdf(Request $request)
{
    $query = Enfant::query()->with('categorie');

    if ($request->filled('categorie')) {
        $query->where('categorie_id', $request->categorie);
    }
    if ($request->filled('classe')) {
        $query->where('classe', 'like', '%' . $request->classe . '%');
    }
    if ($request->filled('sexe')) {
        $query->where('sexe', $request->sexe);
    }

    $enfants = $query->get();

    $pdf = Pdf::loadView('exports.enfants-filtre', compact('enfants'));
    return $pdf->download('enfants-filtrés.pdf');
}
}

