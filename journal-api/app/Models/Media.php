<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $table = 'medias';

    protected $fillable = [
        'user_id',    // Propriétaire du média
        'note_id',    // Optionnel : note associée si c’est un média d’une note
        'type',       // 'profile', 'note', etc.
        'chemin',     // chemin du fichier
    ];

    /**
     * 🔹 Relation vers l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 🔹 Relation vers la note associée (si c’est un média de note)
     */
    public function note()
    {
        return $this->belongsTo(Note::class);
    }

    /**
     * 🔹 Accesseur pratique pour obtenir l'URL complète du média
     */
    public function getUrlAttribute()
    {
        return $this->chemin ? asset('storage/' . $this->chemin) : null;
    }
}
