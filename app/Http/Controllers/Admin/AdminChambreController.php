<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chambre;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminChambreController extends Controller
{
    /**
     * Liste toutes les chambres
     * GET /admin/chambres
     */
    public function index()
    {
        $chambres = Chambre::withCount(['reservations', 'photos'])
            ->with('photos')
            ->latest()
            ->get();

        return view('admin.chambres.index', compact('chambres'));
    }

    /**
     * Formulaire de création
     * GET /admin/chambres/create
     */
    public function create()
    {
        return view('admin.chambres.create');
    }

    /**
     * Enregistre une nouvelle chambre
     * POST /admin/chambres
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'              => ['required', 'string', 'max:255'],
            'description'      => ['required', 'string'],
            'nb_personnes_min' => ['required', 'integer', 'min:1'],
            'nb_personnes_max' => ['required', 'integer', 'gte:nb_personnes_min'],
            'photos.*'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $chambre = Chambre::create([
            'nom'              => $validated['nom'],
            'description'      => $validated['description'],
            'nb_personnes_min' => $validated['nb_personnes_min'],
            'nb_personnes_max' => $validated['nb_personnes_max'],
        ]);

        // Upload des photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $chemin = $photo->store('chambres', 'public');
                Photo::create([
                    'chambre_id' => $chambre->id,
                    'chemin'     => $chemin,
                    'ordre'      => $index,
                ]);
            }
        }

        return redirect()
            ->route('admin.chambres.index')
            ->with('success', "Chambre « {$chambre->nom} » créée avec succès.");
    }

    /**
     * Formulaire d'édition
     * GET /admin/chambres/{chambre}/edit
     */
    public function edit(Chambre $chambre)
    {
        $chambre->load('photos');
        return view('admin.chambres.edit', compact('chambre'));
    }

    /**
     * Met à jour une chambre
     * PUT /admin/chambres/{chambre}
     */
    public function update(Request $request, Chambre $chambre)
    {
        $validated = $request->validate([
            'nom'              => ['required', 'string', 'max:255'],
            'description'      => ['required', 'string'],
            'nb_personnes_min' => ['required', 'integer', 'min:1'],
            'nb_personnes_max' => ['required', 'integer', 'gte:nb_personnes_min'],
            'photos.*'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $chambre->update([
            'nom'              => $validated['nom'],
            'description'      => $validated['description'],
            'nb_personnes_min' => $validated['nb_personnes_min'],
            'nb_personnes_max' => $validated['nb_personnes_max'],
        ]);

        // Ajout de nouvelles photos
        if ($request->hasFile('photos')) {
            $dernierOrdre = $chambre->photos()->max('ordre') ?? -1;
            foreach ($request->file('photos') as $index => $photo) {
                $chemin = $photo->store('chambres', 'public');
                Photo::create([
                    'chambre_id' => $chambre->id,
                    'chemin'     => $chemin,
                    'ordre'      => $dernierOrdre + $index + 1,
                ]);
            }
        }

        return redirect()
            ->route('admin.chambres.index')
            ->with('success', "Chambre « {$chambre->nom} » modifiée avec succès.");
    }

    /**
     * Supprime une chambre et ses photos
     * DELETE /admin/chambres/{chambre}
     */
    public function destroy(Chambre $chambre)
    {
        // Supprimer les fichiers photos du stockage
        foreach ($chambre->photos as $photo) {
            Storage::disk('public')->delete($photo->chemin);
        }

        $nom = $chambre->nom;
        $chambre->delete(); // Les photos/tarifs/réservations sont supprimés en cascade (onDelete cascade)

        return redirect()
            ->route('admin.chambres.index')
            ->with('success', "Chambre « $nom » supprimée.");
    }

    /**
     * Supprime une photo spécifique
     * DELETE /admin/photos/{photo}
     */
    public function destroyPhoto(Photo $photo)
    {
        $photo->supprimerFichier();
        $photo->delete();

        return back()->with('success', 'Photo supprimée.');
    }
}
