<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BienMobil;
use App\Models\Contrat;

class AdminController extends Controller
{
    /**
     * Page d'accueil admin (tableau de bord avec 3 cartes)
     */
    public function index()
    {
        $stats = [
            'users'     => User::count(),
            'biens'     => BienMobil::count(),
            'contrats'  => Contrat::count(),
        ];

        return view('admin.index', compact('stats'));
    }

    /**
     * Liste de tous les utilisateurs (trié par ID descendant, sans created_at)
     */
    public function users()
    {
        $users = User::orderBy('id', 'desc')->paginate(15);
        return view('admin.users', compact('users'));
    }

    /**
     * Liste de tous les biens (trié par ID descendant)
     */
    public function biens()
    {
        $biens = BienMobil::orderBy('id', 'desc')->with('user')->paginate(15);
        return view('admin.biens', compact('biens'));
    }

    /**
     * Liste de tous les contrats (trié par ID descendant)
     */
    public function contrats()
    {
        $contrats = Contrat::orderBy('id', 'desc')->with(['user', 'proprietaire', 'bienMobil'])->paginate(15);
        return view('admin.contrats', compact('contrats'));
    }
}