<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UsersController extends Controller
{
    // ============================
    // Affiche les informations de l'utilisateur par ID
    // ============================
    public function show($id)
    {
        $user = User::with('profilePhoto')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    // ============================
    // Met à jour le profil de l'utilisateur (y compris photo)
    // ============================
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191|unique:users,email,' . $user->id,
            'password' => ['nullable', Password::defaults()],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json([
            'success' => true,
            'data' => $user->load('profilePhoto')
        ]);
    }

    // ============================
    // Upload photo de profil séparé (API)
    // ============================
    public function uploadProfilePhoto(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $image = $request->file('photo');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('media'), $imageName);

        $media = $user->profilePhoto;
        if ($media) {
            if (file_exists(public_path('media/' . $media->chemin))) {
                unlink(public_path('media/' . $media->chemin));
            }
            $media->chemin = $imageName;
            $media->save();
        } else {
            Media::create([
                'user_id' => $user->id,
                'type' => 'profile',
                'chemin' => $imageName,
            ]);
        }

        return response()->json([
            'photo_url' => "/media/$imageName"
        ]);
    }

    // ============================
    // Supprimer un utilisateur
    // ============================
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $media = $user->profilePhoto;
        if ($media) {
            if (file_exists(public_path('media/' . $media->chemin))) {
                unlink(public_path('media/' . $media->chemin));
            }
            $media->delete();
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Utilisateur supprimé'
        ]);
    }

    // ============================
    // Récupérer la liste des utilisateurs (contacts) sauf l'utilisateur courant
    // ============================
    public function getContacts()
    {
        $currentUserId = Auth::id();

        // Retourner tous les utilisateurs sauf l'utilisateur courant
        $users = User::where('id', '!=', $currentUserId)
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }
}
