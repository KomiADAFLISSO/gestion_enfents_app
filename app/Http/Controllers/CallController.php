<?php

namespace App\Http\Controllers;

use App\Models\User;            // ← Bien importé
use Illuminate\Http\Request;

class CallController extends Controller
{
    // La signature doit être show(User $user)
    public function show(User $user)
    {
        // Vérifie que $user est bien reçu
        // dd($user);

        return view('messageries.call', compact('user'));
    }

    public function sendSignal(Request $request)
    {
        $request->validate([
            'toUserId' => 'required|integer',
            'signalData' => 'required',
        ]);

        $fromUserId = Auth::id();
        $toUserId = $request->toUserId;
        $signalData = $request->signalData;

        event(new WebRTCSignal($toUserId, $fromUserId, $signalData));

        return response()->json(['status' => 'signal sent']);
    }
}
