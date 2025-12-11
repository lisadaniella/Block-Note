<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Partage;
use App\Models\User;
use App\Models\Media;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Statistiques utilisateur (exclure les notes en corbeille)
        $totalNotes = Note::active()->where('user_id', $user->id)->count();
        // In the `partages` migration the foreign key column is named `utilisateur_id`
        // so query using that column name.
        $totalPartages = Partage::where('utilisateur_id', $user->id)->count();
        $totalMedias = Media::where('user_id', $user->id)->count();

        // Dernières notes de l'utilisateur (exclure corbeille, charger aussi le contenu et les médias)
        $dernieresNotes = Note::with('medias')
            ->active()
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'photo' => $user->photo 
                    ? asset('storage/' . $user->photo)
                    : asset('images/default-avatar.png'),
            ],
            'stats' => [
                'notes' => $totalNotes,
                'partages' => $totalPartages,
                'medias' => $totalMedias,
            ],
            'dernieres_notes' => $dernieresNotes,
        ]);
    }

    // Récupérer les notes en corbeille pour l'utilisateur
    public function trash()
    {
        $user = Auth::user();

        $trashedNotes = Note::with('medias')
            ->onlyTrashed()
            ->where('user_id', $user->id)
            ->orderBy('deleted_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $trashedNotes,
        ]);
    }

    // Restaurer une note de la corbeille
    public function restoreFromTrash($id)
    {
        $note = Note::onlyTrashed()->findOrFail($id);
        $note->restore();

        return response()->json(['success' => true, 'message' => 'Note restaurée', 'data' => $note]);
    }

    // Supprimer définitivement une note de la corbeille
    public function permanentDelete($id)
    {
        $note = Note::onlyTrashed()->findOrFail($id);

        // Supprimer les fichiers médias
        foreach ($note->medias as $media) {
            if (file_exists(storage_path('app/public/media/' . $media->chemin))) {
                unlink(storage_path('app/public/media/' . $media->chemin));
            }
            $media->delete();
        }

        $note->forceDelete();

        return response()->json(['success' => true, 'message' => 'Note supprimée définitivement']);
    }
}
