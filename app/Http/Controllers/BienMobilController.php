<?php

namespace App\Http\Controllers;

use App\Models\BienMobil;
use App\Models\Contrat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BienMobilController extends Controller
{
    public function index()
    {
        $biens = BienMobil::latest()->paginate(12);
        return view('biens.index', compact('biens'));
    }

    public function show(BienMobil $bien)
    {
        $contrat = null;

        if (auth()->check()) {
            $contrat = Contrat::where('bien_id', $bien->id)
                ->where('user_id', auth()->id())
                ->latest()
                ->first();
        }

        return view('biens.show', compact('bien', 'contrat'));
    }

    public function create()
    {
        return view('biens.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ville' => 'required|string|max:100',
            'adresse' => 'required|string|max:255',
            'prix_mensuel' => 'required|numeric|min:0',
            'surface' => 'required|numeric|min:0',
            'type' => 'required|in:studio,appartement,maison,villa',
            'chambres' => 'required|integer|min:0|max:20',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $validated['user_id'] = auth()->id();
        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $image) {
                $paths[] = $image->store('biens', 'public');
            }
            $validated['images'] = $paths;
        }
        BienMobil::create($validated);
        return redirect()->route('biens.index')
            ->with('success', 'Bien créé avec succès');
    }

    public function edit(BienMobil $bien)
    {
        if (auth()->id() !== $bien->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }
        return view('biens.edit', compact('bien'));
    }

    public function update(Request $request, BienMobil $bien)
    {
        if (auth()->id() !== $bien->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'ville' => 'required|string|max:100',
            'adresse' => 'required|string|max:255',
            'prix_mensuel' => 'required|numeric|min:0',
            'surface' => 'required|numeric|min:0',
            'type' => 'required|in:studio,appartement,maison,villa',
            'chambres' => 'required|integer|min:0|max:20',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        if ($request->hasFile('images')) {
            if ($bien->images) {
                foreach ($bien->images as $img) {
                    Storage::disk('public')->delete($img);
                }
            }

            $paths = [];
            foreach ($request->file('images') as $image) {
                $paths[] = $image->store('biens', 'public');
            }

            $validated['images'] = $paths;
        }

        $bien->update($validated);

        return redirect()->route('biens.show', $bien)
            ->with('success', 'Bien mis à jour');
    }

    public function destroy(BienMobil $bien)
    {
        if (auth()->id() !== $bien->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        if ($bien->images) {
            foreach ($bien->images as $img) {
                Storage::disk('public')->delete($img);
            }
        }

        $bien->delete();

        return redirect()->route('biens.index')
            ->with('success', 'Bien supprimé');
    }

    public function search(Request $request)
    {
        $query = BienMobil::query();

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('adresse', 'like', "%{$request->q}%")
                  ->orWhere('ville', 'like', "%{$request->q}%")
                  ->orWhere('description', 'like', "%{$request->q}%");
            });
        }

        if ($request->filled('ville')) {
            $query->where('ville', 'like', "%{$request->ville}%");
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('prix_min')) {
            $query->where('prix_mensuel', '>=', $request->prix_min);
        }

        if ($request->filled('prix_max')) {
            $query->where('prix_mensuel', '<=', $request->prix_max);
        }
        if ($request->filled('chambres')) {
            $query->where('chambres', '>=', $request->chambres);
        }

        $biens = $query->latest()->paginate(12);

        return view('biens.index', compact('biens'));
    }
    public function adminIndex()
        {
            $biens = BienMobil::orderBy('id', 'desc')->with('user')->paginate(15);
            return view('admin.biens', compact('biens'));
        }
}