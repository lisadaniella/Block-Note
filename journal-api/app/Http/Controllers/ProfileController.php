<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Upload de la photo de profil
     */
    public function uploadProfilePhoto(Request $request)
    {
        $user = $request->user(); // utilisateur connecté

        // Validation du fichier
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Stockage de l'image dans storage/app/public/uploads/profiles
        $path = $request->file('photo')->store('uploads/profiles', 'public');

        // Vérifie si l'utilisateur a déjà une photo de profil
        $media = $user->profilePhoto;

        if ($media) {
            // Supprime l'ancienne photo si elle existe
            if (Storage::disk('public')->exists($media->chemin)) {
                Storage::disk('public')->delete($media->chemin);
            }
            // Met à jour le chemin
            $media->chemin = $path;
            $media->save();
        } else {
            // Crée une nouvelle entrée Media
            $media = Media::create([
                'user_id' => $user->id,
                'type' => 'profile',
                'chemin' => $path,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Photo de profil mise à jour avec succès',
            'photo_url' => asset('storage/' . $path), // chemin public utilisable dans le frontend
        ], 200);
    }
}
