<?php

namespace App\Http\Controllers;

use App\Models\Echange;
use App\Models\User;
use Illuminate\Http\Request;

class MessagerieController extends Controller
{
    /**
     * Affiche la liste des utilisateurs et la conversation sélectionnée
     */
    public function index(Request $request)
    {
        $userId = auth()->id();
        $selectedUserId = $request->get('user_id');

        // Liste des utilisateurs sauf moi
        $users = User::where('id', '!=', $userId)->get();

        // Récupération des échanges uniquement si un utilisateur est sélectionné
        $echanges = collect();
        if ($selectedUserId) {
            $echanges = Echange::where(function ($query) use ($userId, $selectedUserId) {
                    $query->where('from_user_id', $userId)->where('to_user_id', $selectedUserId);
                })
                ->orWhere(function ($query) use ($userId, $selectedUserId) {
                    $query->where('from_user_id', $selectedUserId)->where('to_user_id', $userId);
                })
                ->with('emetteur')
                ->orderBy('created_at')
                ->get();
        }
        if ($selectedUserId) {
    // Marquer les messages du contact comme vus
    Echange::where('from_user_id', $selectedUserId)
        ->where('to_user_id', $userId)
        ->where('statut', '!=', 'vu')
        ->update(['statut' => 'vu']);
}


        return view('messageries.index', compact('echanges', 'users', 'selectedUserId'));
    }

    /**
     * Enregistre un nouveau message (texte / media / audio)
     */
    public function store(Request $request)
    {
        $request->validate([
            'to_user_id' => 'required|exists:users,id',
            'contenu'    => 'nullable|string',
            'media'      => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi',
        'audio' => 'nullable|file|mimes:mp3,wav,webm,ogg|max:10240',
        ]);

        $mediaPath = null;
        $audioPath = null;

        // Stocker média si présent
        if ($request->hasFile('media')) {
            $mediaPath = $request->file('media')->store('echanges_media', 'public');
        }
        if ($request->hasFile('media')) {
    $media = $request->file('media');
    $extension = $media->getClientOriginalExtension();
    $filename = uniqid() . '.' . $extension;

    $path = $media->storeAs('echanges', $filename, 'public');
    $echange->media = $path;
}


        // Stocker audio si présent
        if ($request->hasFile('audio')) {
            $audioPath = $request->file('audio')->store('echanges_audio', 'public');
        }

        // Création de l’échange
        $echange = Echange::create([
            'from_user_id' => auth()->id(),
            'to_user_id'   => $request->to_user_id,
            'contenu'      => $request->contenu,
            'media'        => $mediaPath,
            'audio'        => $audioPath,
            'statut'       => 'envoye',
        ]);

        // Si Ajax ou JS veut un retour JSON
        if ($request->expectsJson()) {
            return response()->json([
                'success'     => true,
                'id'          => $echange->id,
                'contenu'     => $echange->contenu,
                'media'       => $echange->media,
                'audio'       => $echange->audio,
                'created_at'  => $echange->created_at->format('Y-m-d H:i:s'),
            ]);
        }

        // Sinon, retour classique vers la même conversation
        return redirect()->route('messageries.index', ['user_id' => $request->to_user_id])
                         ->with('success', 'Message envoyé avec succès');
    }

    public function show(\App\Models\Echange $echange)
{
    if (auth()->id() !== $echange->from_user_id && auth()->id() !== $echange->to_user_id) {
        abort(403);
    }

    $extension = null;

    if ($echange->media) {
        $extension = pathinfo($echange->media, PATHINFO_EXTENSION);
    } elseif ($echange->audio) {
        $extension = pathinfo($echange->audio, PATHINFO_EXTENSION);
    }

    return view('messageries.show', compact('echange', 'extension'));
}



}
