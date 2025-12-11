<?php

namespace App\Http\Controllers;

use App\Models\Historique;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoriquesController extends Controller
{
    // ============================
    // Liste tous les historiques pour une note donnée
    // ============================
    public function index($note_id)
    {
        $note = Note::where('user_id', Auth::id())->findOrFail($note_id);
        $historiques = Historique::where('note_id', $note->id)->get();

        return response()->json([
            'success' => true,
            'data' => $historiques
        ]);
    }

    // ============================
    // Crée un nouvel historique
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'note_id' => 'required|exists:notes,id',
            'modification' => 'required|string'
        ]);

        $note = Note::findOrFail($request->note_id);
        if ($note->user_id != Auth::id()) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $historique = Historique::create($request->only('note_id', 'modification'));

        return response()->json([
            'success' => true,
            'data' => $historique
        ], 201);
    }

    // ============================
    // Affiche un historique précis
    // ============================
    public function show($id)
    {
        $historique = Historique::findOrFail($id);

        $note = Note::findOrFail($historique->note_id);
        if ($note->user_id != Auth::id()) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $historique
        ]);
    }

    // ============================
    // Supprime un historique
    // ============================
    public function destroy($id)
    {
        $historique = Historique::findOrFail($id);

        $note = Note::findOrFail($historique->note_id);
        if ($note->user_id != Auth::id()) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $historique->delete();

        return response()->json([
            'success' => true,
            'message' => 'Historique supprimé'
        ]);
    }
}
