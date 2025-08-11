<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Liste de tous les utilisateurs
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // Changer le rôle d'un utilisateur
    public function promote(User $user)
    {
        $user->role = 'admin';
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur promu en administrateur.');
    }
}
