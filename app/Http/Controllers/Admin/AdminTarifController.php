<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chambre;
use App\Models\Saison;
use App\Models\Tarif;
use Illuminate\Http\Request;

class AdminTarifController extends Controller
{
    /**
     * Liste tous les tarifs (groupés par chambre)
     * GET /admin/tarifs
     */
    public function index()
    {
        $tarifs   = Tarif::with(['chambre', 'saison'])->get();
        $chambres = Chambre::all();
        $saisons  = Saison::orderBy('date_debut')->get();

        return view('admin.tarifs.index', compact('tarifs', 'chambres', 'saisons'));
    }

    /**
     * Formulaire de création
     * GET /admin/tarifs/create
     */
    public function create()
    {
        $chambres = Chambre::all();
        $saisons  = Saison::orderBy('date_debut')->get();

        return view('admin.tarifs.create', compact('chambres', 'saisons'));
    }

    /**
     * Enregistre ou met à jour un tarif (upsert par chambre+saison)
     * POST /admin/tarifs
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'chambre_id'    => ['required', 'exists:chambres,id'],
            'saison_id'     => ['required', 'exists:saisons,id'],
            'prix_nuit'     => ['required', 'numeric', 'min:0'],
            'prix_personne' => ['nullable', 'numeric', 'min:0'],
        ]);

        Tarif::updateOrCreate(
            [
                'chambre_id' => $validated['chambre_id'],
                'saison_id'  => $validated['saison_id'],
            ],
            [
                'prix_nuit'     => $validated['prix_nuit'],
                'prix_personne' => $validated['prix_personne'] ?? null,
            ]
        );

        return redirect()
            ->route('admin.tarifs.index')
            ->with('success', 'Tarif enregistré avec succès.');
    }

    /**
     * Formulaire d'édition
     * GET /admin/tarifs/{tarif}/edit
     */
    public function edit(Tarif $tarif)
    {
        $chambres = Chambre::all();
        $saisons  = Saison::orderBy('date_debut')->get();

        return view('admin.tarifs.edit', compact('tarif', 'chambres', 'saisons'));
    }

    /**
     * Met à jour un tarif
     * PUT /admin/tarifs/{tarif}
     */
    public function update(Request $request, Tarif $tarif)
    {
        $validated = $request->validate([
            'chambre_id'    => ['required', 'exists:chambres,id'],
            'saison_id'     => ['required', 'exists:saisons,id'],
            'prix_nuit'     => ['required', 'numeric', 'min:0'],
            'prix_personne' => ['nullable', 'numeric', 'min:0'],
        ]);

        $tarif->update($validated);

        return redirect()
            ->route('admin.tarifs.index')
            ->with('success', 'Tarif modifié avec succès.');
    }

    /**
     * Supprime un tarif
     * DELETE /admin/tarifs/{tarif}
     */
    public function destroy(Tarif $tarif)
    {
        $tarif->delete();

        return redirect()
            ->route('admin.tarifs.index')
            ->with('success', 'Tarif supprimé.');
    }
}
