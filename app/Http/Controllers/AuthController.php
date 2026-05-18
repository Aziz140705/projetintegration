<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Traite la connexion de l'utilisateur
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ], [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'Veuillez entrer une adresse email valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caracteres.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('biens.index'))
                ->with('success', 'Connexion reussie !');
        }

        return back()
            ->withErrors([
                'email' => 'Email ou mot de passe incorrect.',
            ])
            ->onlyInput('email');
    }

    /**
     * Affiche le formulaire d'inscription
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Traite l'inscription
     * Le role est FORCE a "user" par defaut et ne peut pas etre "admin" depuis le formulaire
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nom'       => ['required', 'string', 'max:255'],
            'prenom'    => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'password'  => ['required', 'min:6', 'confirmed'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'role'      => ['nullable', 'in:user,admin'],
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'nom.max' => 'Le nom ne doit pas depasser 255 caracteres.',
            'prenom.required' => 'Le prenom est obligatoire.',
            'prenom.max' => 'Le prenom ne doit pas depasser 255 caracteres.',
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'Veuillez entrer une adresse email valide.',
            'email.unique' => 'Cette adresse email est deja utilisee.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caracteres.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'telephone.max' => 'Le numero de telephone ne doit pas depasser 20 caracteres.',
        ]);

        // Hashage securise du mot de passe
        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'user';

        $user = User::create($validated);
        // Connexion automatique apres inscription
        Auth::login($user);

        return redirect()->route('biens.index')
            ->with('success', 'Inscription reussie ! Bienvenue ' . $user->prenom . ' !');
    }

    /**
     * Deconnexion de l'utilisateur
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('biens.index')
            ->with('success', 'Vous avez ete deconnecte avec succes.');
    }
}