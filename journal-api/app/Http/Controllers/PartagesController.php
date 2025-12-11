<?php

namespace App\Http\Controllers;

use App\Models\Partage;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartagesController extends Controller
{
    // ============================
    // Affiche tous les partages de l'utilisateur connecté
    // ============================
    public function index()
    {
        $partages = Partage::where('utilisateur_id', Auth::id())->get();

        return response()->json([
            'success' => true,
            'data' => $partages
        ]);
    }

    // ============================
    // Crée un nouveau partage
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'note_id' => 'required|exists:notes,id',        // note doit exister
            'user_id' => 'required|exists:users,id'        // utilisateur doit exister
        ]);

        $note = Note::findOrFail($request->note_id);

        if ($note->user_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé'
            ], 403);
        }

        // Mapping: modèle Partage attend 'utilisateur_id'
        $partage = Partage::create([
            'note_id' => $request->note_id,
            'utilisateur_id' => $request->user_id,
        ]);

        return response()->json([
            'success' => true,
            'data' => $partage
        ], 201);
    }

    // ============================
    // Supprime un partage
    // ============================
    public function destroy($id)
    {
        $partage = Partage::findOrFail($id);
        $note = $partage->note;

        // Allow deletion if the authenticated user is either the owner of the note (sender)
        // or the recipient (utilisateur_id) so recipients can "remove" a partage.
        $currentUserId = Auth::id();
        $isNoteOwner = $note && $note->user_id == $currentUserId;
        $isRecipient = $partage->utilisateur_id == $currentUserId;

        if (! $isNoteOwner && ! $isRecipient) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé'
            ], 403);
        }

        $partage->delete();

        return response()->json([
            'success' => true,
            'message' => 'Partage supprimé'
        ]);
    }

    // ============================
    // Notes reçues par l'utilisateur connecté
    // ============================
    public function received()
    {
        $userId = Auth::id();

        $partages = Partage::with(['note.medias', 'note.utilisateur'])
            ->where('utilisateur_id', $userId)
            ->get();

        // Retourner les notes avec métadonnées
        $notes = $partages->map(function ($p) {
            $note = $p->note;
            if (! $note) return null;
            $note->shared_by = $note->utilisateur ? $note->utilisateur->name : null;
            $note->partage_id = $p->id;
            return $note;
        })->filter()->values();

        return response()->json([
            'success' => true,
            'data' => $notes
        ]);
    }

    // ============================
    // Partages envoyes par l'utilisateur (avec destinataires)
    // ============================
    public function sent()
    {
        $userId = Auth::id();

        // Récupérer tous les partages des notes de l'utilisateur courant
        $partages = Partage::with(['note', 'utilisateur'])
            ->whereHas('note', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Mapper le résultat pour inclure infos utiles
        $result = $partages->map(function ($p) {
            return [
                'partage_id' => $p->id,
                'note_id' => $p->note ? $p->note->id : null,
                'note_titre' => $p->note ? $p->note->titre : null,
                'destinataire' => $p->utilisateur ? [ 
                    'id' => $p->utilisateur->id, 
                    'name' => $p->utilisateur->name, 
                    'email' => $p->utilisateur->email 
                ] : null,
                'created_at' => $p->created_at,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }
}
