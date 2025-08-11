<?php

use Illuminate\Support\Facades\Broadcast;

// Canal privé pour les appels directs entre utilisateurs
Broadcast::channel('appel.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

// Canal de présence (optionnel pour savoir qui est connecté)
Broadcast::channel('presence.users', function ($user) {
    return [
        'id' => $user->id,
        'name' => $user->name,
    ];
});
