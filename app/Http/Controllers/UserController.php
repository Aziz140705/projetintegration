<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // ← Assure-toi que cette ligne existe (import du modèle)

class UserController extends Controller
{
    /**
     * Affiche le profil de l'utilisateur
     */
    public function show()
    {
        $user = Auth::user();

        return view('users.show', compact('user'));
    }

    /**
     * Affiche le formulaire d'édition du profil
     */
    public function edit($id = null)
    {
        $user = Auth::user();

        // Si un ID est fourni, vérifier que c'est le profil de l'utilisateur actuel
        if ($id && $user->id !== (int) $id) {
            abort(403, 'Accès non autorisé.');
        }

        return view('users.edit', compact('user'));
    }

    /**
     * Met à jour le profil de l'utilisateur
     */
    public function update(Request $request, $id = null)
    {
        $user = Auth::user();

        // Si un ID est fourni, vérifier que c'est le profil de l'utilisateur actuel
        if ($id && $user->id !== (int) $id) {
            abort(403);
        }

        $validated = $request->validate([
            'prenom'     => ['required', 'string', 'max:255'],
            'nom'        => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'telephone'  => ['nullable', 'string', 'max:20'],
            'password'   => ['nullable', 'min:6', 'confirmed'],
        ]);

        // Mise à jour des champs
        $user->prenom    = $validated['prenom'];
        $user->nom       = $validated['nom'];
        $user->email     = $validated['email'];
        $user->telephone = $validated['telephone'] ?? $user->telephone;

        // Mise à jour du mot de passe uniquement si fourni
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile')
            ->with('success', 'Profil mis à jour avec succès !');
    }

    /**
     * Liste tous les utilisateurs pour l'admin (sans utiliser created_at)
     */
    public function adminIndex()
    {
        $users = User::orderBy('id', 'desc')->paginate(15);
        return view('admin.users', compact('users'));
    }
}