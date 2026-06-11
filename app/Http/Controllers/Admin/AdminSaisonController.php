<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Saison;
use Illuminate\Http\Request;

class AdminSaisonController extends Controller
{
    /**
     * Liste toutes les saisons
     * GET /admin/saisons
     */
    public function index()
    {
        $saisons = Saison::withCount('tarifs')->orderBy('date_debut')->get();
        return view('admin.saisons.index', compact('saisons'));
    }

    /**
     * Formulaire de création
     * GET /admin/saisons/create
     */
    public function create()
    {
        return view('admin.saisons.create');
    }

    /**
     * Enregistre une nouvelle saison
     * POST /admin/saisons
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'        => ['required', 'string', 'max:255'],
            'date_debut' => ['required', 'date'],
            'date_fin'   => ['required', 'date', 'after_or_equal:date_debut'],
        ]);

        Saison::create($validated);

        return redirect()
            ->route('admin.saisons.index')
            ->with('success', "Saison « {$validated['nom']} » créée.");
    }

    /**
     * Formulaire d'édition
     * GET /admin/saisons/{saison}/edit
     */
    public function edit(Saison $saison)
    {
        return view('admin.saisons.edit', compact('saison'));
    }

    /**
     * Met à jour une saison
     * PUT /admin/saisons/{saison}
     */
    public function update(Request $request, Saison $saison)
    {
        $validated = $request->validate([
            'nom'        => ['required', 'string', 'max:255'],
            'date_debut' => ['required', 'date'],
            'date_fin'   => ['required', 'date', 'after_or_equal:date_debut'],
        ]);

        $saison->update($validated);

        return redirect()
            ->route('admin.saisons.index')
            ->with('success', "Saison « {$saison->nom} » modifiée.");
    }

    /**
     * Supprime une saison
     * DELETE /admin/saisons/{saison}
     */
    public function destroy(Saison $saison)
    {
        // Vérifier si la saison a des tarifs associés
        if ($saison->tarifs()->count() > 0) {
            return redirect()
                ->route('admin.saisons.index')
                ->with('error', "Impossible de supprimer la saison « {$saison->nom} » car elle a des tarifs associés.");
        }

        $nom = $saison->nom;
        $saison->delete();

        return redirect()
            ->route('admin.saisons.index')
            ->with('success', "Saison « $nom » supprimée.");
    }
}
