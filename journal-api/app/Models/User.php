<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'media_id', // Clé étrangère vers la table medias (photo de profil)
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     *  Relation : un utilisateur possède plusieurs notes
     */
    public function notes()
    {
        return $this->hasMany(Note::class, 'user_id');
    }

    /**
     * 🔹 Relation : un utilisateur possède plusieurs partages
     */
    public function partages()
    {
        return $this->hasMany(Partage::class);
    }

    /**
     * 🔹 Relation : un utilisateur possède plusieurs médias
     */
    public function medias()
    {
        return $this->hasMany(Media::class);
    }

    /**
     * 🔹 Relation : un utilisateur a un média principal (photo de profil)
     */
    public function media()
    {
        return $this->belongsTo(Media::class, 'media_id');
    }

    /**
     * 🔹 Relation alternative : photo de profil via type 'profile' (optionnel)
     */
    public function profilePhoto()
    {
        return $this->hasOne(Media::class)->where('type', 'profile');
    }

    /**
     * 🔹 Accesseur pratique pour récupérer l’URL complète de la photo de profil
     */
    public function getPhotoProfilAttribute()
    {
        // Priorité : media_id
        if ($this->media && $this->media->chemin) {
            return asset('storage/' . $this->media->chemin);
        }

        // Option alternative : media type 'profile'
        $profile = $this->profilePhoto;
        if ($profile && $profile->chemin) {
            return asset('storage/' . $profile->chemin);
        }

        // Sinon : champ 'photo' ou image par défaut
        return $this->photo
            ? asset('storage/' . $this->photo)
            : asset('images/default-avatar.png');
    }
}
