<?php

namespace App\Http\Controllers;

use App\Models\Contrat;
use App\Models\BienMobil;
use App\Models\User;
use App\Models\Notification as Notif;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;


class ContratController extends Controller
{


public function downloadPdf(Contrat $contrat)
{
    if ($contrat->status !== 'approved') {
        abort(403, "Le contrat n'est pas encore finalise.");
    }

    $contrat->load(['user', 'proprietaire', 'bienMobil']);

    $pdf = Pdf::loadView('contrats.pdf_contrat', compact('contrat'));

    return $pdf->download('contrat-' . $contrat->num_contrat . '.pdf');

}    
public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $contrats = Contrat::with(['user', 'proprietaire', 'bienMobil'])->latest()->paginate(15);
        } else {
            $contrats = Contrat::where('user_id', $user->id)
                ->orWhere('proprietaire_id', $user->id)
                ->with(['user', 'proprietaire', 'bienMobil'])
                ->latest()
                ->paginate(15);
        }
        $contrats->load(['user', 'proprietaire', 'bienMobil']);

        return view('contrats.index', compact('contrats'));
    }

    public function show(Contrat $contrat)
    {
        return view('contrats.show', compact('contrat'));
    }

    public function create(Request $request)
    {
        $bien_id = $request->query('bien_id');

        if ($bien_id) {
            $bien = BienMobil::findOrFail($bien_id);

            if (auth()->id() === $bien->user_id) {
                abort(403, "Vous ne pouvez pas louer votre propre bien");
            }

            return view('contrats.create', compact('bien'));
        }

        $biens = BienMobil::where('user_id', '!=', auth()->id())->get();
        return view('contrats.create', compact('biens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bien_id' => 'required|exists:bien_mobils,id',
            'date_deb' => 'required|date|after_or_equal:today',
            'duree_mois' => 'required|integer|min:1|max:60',
            'date_fin' => 'required|date|after:date_deb',
            'prix' => 'required|numeric|min:0',
            'message_locataire' => 'nullable|string|max:500',
        ], [
            'bien_id.required' => 'Veuillez selectionner un bien immobilier.',
            'bien_id.exists' => 'Le bien selectionne n\'existe pas.',
            'date_deb.required' => 'Veuillez choisir une date de debut.',
            'date_deb.date' => 'La date de debut n\'est pas valide.',
            'date_deb.after_or_equal' => 'La date de debut doit etre aujourd\'hui ou une date future.',
            'duree_mois.required' => 'Veuillez indiquer la duree en mois.',
            'duree_mois.integer' => 'La duree doit etre un nombre entier.',
            'duree_mois.min' => 'La duree minimale est de 1 mois.',
            'duree_mois.max' => 'La duree maximale est de 60 mois (5 ans).',
            'date_fin.required' => 'La date de fin est obligatoire.',
            'date_fin.date' => 'La date de fin n\'est pas valide.',
            'date_fin.after' => 'La date de fin doit etre apres la date de debut.',
            'prix.required' => 'Veuillez indiquer le prix mensuel.',
            'prix.numeric' => 'Le prix doit etre un nombre.',
            'prix.min' => 'Le prix doit etre positif.',
            'message_locataire.max' => 'Le message ne doit pas depasser 500 caracteres.',
        ]);

        $dateDeb = strtotime($validated['date_deb']);
        $dateFin = strtotime($validated['date_fin']);
        $expectedDateFin = strtotime('+' . $validated['duree_mois'] . ' months', $dateDeb);
        $diffJours = abs(($dateFin - $expectedDateFin) / 86400);

        if ($diffJours > 5) {
            return back()->withErrors(['date_fin' => 'La date de fin ne correspond pas a la duree de ' . $validated['duree_mois'] . ' mois demandee.'])->withInput();
        }

        $bien = BienMobil::findOrFail($validated['bien_id']);
        if (auth()->id() === $bien->user_id) abort(403);

        $num_contrat = 'PENDING-' . strtoupper(Str::random(8));

        $contrat = Contrat::create([
            'user_id' => auth()->id(),
            'proprietaire_id' => $bien->user_id,
            'bien_id' => $validated['bien_id'],
            'date_deb' => $validated['date_deb'],
            'date_fin' => $validated['date_fin'],
            'prix' => $validated['prix'],
            'num_contrat' => $num_contrat,
            'status' => 'locataire_validated',
        ]);

        // Notifier le proprietaire
        Notif::create([
            'user_id' => $bien->user_id,
            'type' => 'contrat_created',
            'message' => auth()->user()->prenom . ' ' . auth()->user()->nom . ' a demande la location de votre ' . $bien->type . ' a ' . $bien->ville . ' (' . $contrat->num_contrat . ')',
            'contrat_id' => $contrat->id,
        ]);

        // Notification au proprietaire
        Notif::create([
            'user_id' => $bien->user_id,
            'type' => 'nouvelle_demande',
            'message' => 'Nouvelle demande de location pour votre ' . $bien->type . ' a ' . $bien->ville . ' par ' . auth()->user()->prenom . ' ' . auth()->user()->nom . '.',
            'contrat_id' => $contrat->id,
        ]);

        // Notification a l'admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notif::create([
                'user_id' => $admin->id,
                'type' => 'nouvelle_demande',
                'message' => 'Nouvelle demande de location #' . $contrat->num_contrat . ' en attente de validation proprietaire.',
                'contrat_id' => $contrat->id,
            ]);
        }

        return redirect()->route('contrats.index')
            ->with('success', 'Demande envoyee et confirmee automatiquement ! En attente du proprietaire.');
    }

    public function edit(Contrat $contrat)
    {
        if ($contrat->status === 'approved') {
            abort(403, "Ce contrat est deja approuve et ne peut plus etre modifie.");
        }
        if (auth()->id() !== $contrat->user_id && 
            auth()->id() !== $contrat->proprietaire_id && 
            auth()->user()->role !== 'admin') {
            abort(403);
        }
        $biens = BienMobil::all();
        return view('contrats.edit', compact('contrat', 'biens'));
}

    public function update(Request $request, Contrat $contrat)
{
    if ($contrat->status === 'approved') {
        abort(403, "Ce contrat est deja approuve et ne peut plus etre modifie.");
    }

    $validated = $request->validate([
        'bien_id' => 'required|exists:bien_mobils,id',
        'date_deb' => 'required|date',
        'date_fin' => 'required|date|after:date_deb',
        'prix' => 'required|numeric|min:0',
        'num_contrat' => 'required|string',
    ]);

    $contrat->update($validated);

    return redirect()->route('contrats.show', $contrat)
        ->with('success', 'Contrat mis a jour avec succes');
}

    public function destroy(Contrat $contrat)
    {
        $contrat->delete();
        return redirect()->route('contrats.index')
            ->with('success', 'Contrat supprime avec succes');
    }

       public function confirmByLocataire(Contrat $contrat)
{
    if (auth()->id() == $contrat->proprietaire_id || $contrat->status !== 'pending') {
        abort(403, "Action non autorisee.");
    }

    if (auth()->id() !== $contrat->user_id) {
        abort(403, "Seul le locataire peut confirmer cette demande.");
    }

    $contrat->update(['status' => 'locataire_validated']);

    return back()->with('success', 'Votre demande a ete confirmee ! En attente du proprietaire.');
}

        public function acceptByOwner(Contrat $contrat)
        {   
            if (auth()->id() == $contrat->user_id) abort(403);
            if ($contrat->status !== 'locataire_validated') return back()->with('error', 'Le locataire n\'a pas encore confirme.');

            $contrat->update(['status' => 'proprietaire_accepted']);

            // Notifier l'admin
            $admins = \App\Models\User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notif::create([
                    'user_id' => $admin->id,
                    'type' => 'contrat_accepted',
                    'message' => 'Le proprietaire a accepte la demande de location du contrat ' . $contrat->num_contrat . '. Validation admin requise.',
                    'contrat_id' => $contrat->id,
                ]);
            }

            // Notifier le locataire
            Notif::create([
                'user_id' => $contrat->user_id,
                'type' => 'contrat_accepted',
                'message' => 'Votre demande de location (' . $contrat->num_contrat . ') a ete acceptee par le proprietaire. En attente de validation admin.',
                'contrat_id' => $contrat->id,
            ]);

            return back()->with('success', 'Offre acceptee. En attente de validation par l\'admin.');
        }

        public function finalizeByAdmin(Contrat $contrat)
        {
            if (auth()->user()->role !== 'admin') abort(403);
            if ($contrat->status !== 'proprietaire_accepted') return back()->with('error', 'Cette demande n\'est pas prete a etre finalisee.');

            $contrat->update([
                'status' => 'approved',
                'num_contrat' => 'CONT-' . strtoupper(Str::random(8)),
            ]);

            // Notifier le locataire
            Notif::create([
                'user_id' => $contrat->user_id,
                'type' => 'contrat_finalized',
                'message' => 'Votre contrat de location a ete approuve et finalise ! Numero: ' . $contrat->num_contrat . '. Vous pouvez telecharger le PDF.',
                'contrat_id' => $contrat->id,
            ]);

            // Notifier le proprietaire
            Notif::create([
                'user_id' => $contrat->proprietaire_id,
                'type' => 'contrat_finalized',
                'message' => 'Le contrat de location ' . $contrat->num_contrat . ' a ete approuve et finalise par l\'administration.',
                'contrat_id' => $contrat->id,
            ]);

            return back()->with('success', 'Contrat valide et finalise avec succes.');
        }
        public function adminIndex()
        {
            $contrats = Contrat::orderBy('id', 'desc')->with(['user', 'proprietaire', 'bienMobil'])->paginate(15);
            return view('admin.contrats', compact('contrats'));
        }


}