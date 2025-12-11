<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MediasController extends Controller
{
    // ============================
    // Affiche tous les médias de l'utilisateur connecté
    // ============================
    public function index()
    {
        $userId = Auth::id();

        // Retourne uniquement les médias qui sont attachés à des notes
        // appartenant à l'utilisateur connecté.
        $medias = Media::with(['note', 'user'])
            ->whereHas('note', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $medias
        ]);
    }

    // ============================
    // Stocke un nouveau média uploadé par l'utilisateur
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'fichier' => 'required|file|max:10240', // max 10MB
            'type' => 'required|string|max:50'
        ]);

        $path = $request->file('fichier')->store('medias', 'public');

        $media = Media::create([
            'user_id' => Auth::id(),
            'chemin' => $path,
            'type' => $request->type
        ]);

        return response()->json([
            'success' => true,
            'data' => $media
        ], 201);
    }

    // ============================
    // Supprime un média spécifique
    // ============================
    public function destroy($id)
    {
        $media = Media::where('user_id', Auth::id())->findOrFail($id);

        if (Storage::disk('public')->exists($media->chemin)) {
            Storage::disk('public')->delete($media->chemin);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Média supprimé'
        ]);
    }

    // ============================
    // Affiche un média spécifique
    // ============================
    public function show($id)
    {
        $media = Media::where('user_id', Auth::id())->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $media
        ]);
    }
}
