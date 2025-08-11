<?php

// app/Models/Echange.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Echange extends Model
{
    protected $fillable = [
        'from_user_id', 'to_user_id', 'contenu', 'media', 'audio', 'statut',
    ];

    public function emetteur()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function recepteur()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
    
}
