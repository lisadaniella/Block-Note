<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
    'user_id',
    'titre',
    'contenu',
    'image',
    'statut',
    'publique',
    'deleted_at',
];


    // Une note appartient à un utilisateur
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Une note peut avoir plusieurs médias
    public function medias()
    {
        return $this->hasMany(Media::class);
    }

    // Une note peut avoir plusieurs partages
    public function partages()
    {
        return $this->hasMany(Partage::class);
    }

    // Une note peut avoir plusieurs historiques
    public function historiques()
    {
        return $this->hasMany(Historique::class);
    }

    // Scope pour exclure les notes supprimées (corbeille) par défaut
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }
}
