<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partage extends Model
{
    use HasFactory;

    protected $fillable = [
        'note_id',
        'utilisateur_id',
    ];

    public function note()
    {
        return $this->belongsTo(Note::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class);
    }
}
