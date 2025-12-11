<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Media;
use App\Models\Partage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class NotesController extends Controller
{
    // Lister toutes les notes de l'utilisateur
    public function index()
    {
        $userId = Auth::id();

        // Notes créées par l'utilisateur
        $ownNotes = Note::with('medias')
            ->active()
            ->where('user_id', $userId)
            ->get()
            ->map(function ($n) {
                $n->shared = false;
                $n->shared_by = null;
                return $n;
            });

        // Notes partagées avec l'utilisateur via table partages
        $sharedNoteIds = Partage::where('utilisateur_id', $userId)->pluck('note_id')->toArray();
        $sharedNotes = collect();
        if (!empty($sharedNoteIds)) {
            $sharedNotes = Note::with(['medias', 'utilisateur'])
                ->active()
                ->whereIn('id', $sharedNoteIds)
                ->get()
                ->map(function ($n) {
                    $n->shared = true;
                    $n->shared_by = $n->utilisateur ? $n->utilisateur->name : null;
                    return $n;
                });
        }

        // Fusionner et trier par date de creation (desc)
        $notes = $ownNotes->merge($sharedNotes)->sortByDesc('created_at')->values();

        return response()->json(['success' => true, 'data' => $notes]);
    }

    // Créer une nouvelle note avec médias
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:191',
            'contenu' => 'required|string',
            'publique' => 'nullable|in:0,1,true,false',
            'medias.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $userId = Auth::id();

        $note = Note::create([
            'user_id' => $userId,
            'titre' => $request->titre,
            'contenu' => $request->contenu,
            'publique' => $request->publique ?? false,
        ]);

        if ($request->hasFile('medias')) {
            foreach ($request->file('medias') as $file) {
                $filename = time().'_'.$file->getClientOriginalName();
                $file->storeAs('public/media', $filename);

                Media::create([
                    'note_id' => $note->id,
                    'user_id' => $userId,
                    'type' => 'note',
                    'chemin' => $filename,
                ]);
            }
        }

        $note->load('medias');

        return response()->json(['success' => true, 'data' => $note], 201);
    }

    // Afficher une note précise
    public function show($id)
    {
        $note = Note::with('medias')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $note]);
    }

    // Mettre à jour une note
    public function update(Request $request, $id)
    {
        $note = Note::active()->findOrFail($id);

        $request->validate([
            'titre' => 'sometimes|required|string|max:191',
            'contenu' => 'sometimes|required|string',
            'publique' => 'nullable|in:0,1,true,false',
            'medias.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $note->update($request->only(['titre', 'contenu', 'publique']));

        $userId = Auth::id();

        if ($request->hasFile('medias')) {
            foreach ($request->file('medias') as $file) {
                $filename = time().'_'.$file->getClientOriginalName();
                $file->storeAs('public/media', $filename);

                Media::create([
                    'note_id' => $note->id,
                    'user_id' => $userId,
                    'type' => 'note',
                    'chemin' => $filename,
                ]);
            }
        }

        $note->load('medias');

        return response()->json(['success' => true, 'data' => $note]);
    }



    public function destroy($id)
    {
        // Soft delete: mettre en corbeille au lieu de supprimer définitivement
        $note = Note::active()->findOrFail($id);
        $note->delete();

        return response()->json(['success' => true, 'message' => 'Note supprimée (corbeille)']);
    }
}
