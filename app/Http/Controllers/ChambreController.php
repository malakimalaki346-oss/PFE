<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Saison;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ChambreController extends Controller
{
    /**
     * Liste des chambres avec filtres (date, adultes, enfants, bebes)
     * GET /chambres
     */
    public function index(Request $request)
    {
        $query = Chambre::with(['photos', 'tarifs.saison']);

        // Filtre disponibilite par dates
        if ($request->filled('date_arrivee') && $request->filled('date_depart')) {
            $request->validate([
                'date_arrivee' => 'date|after_or_equal:today',
                'date_depart'  => 'date|after:date_arrivee',
            ]);

            $query->whereDoesntHave('reservations', function ($r) use ($request) {
                $r->whereIn('statut', ['en_attente', 'confirmee'])
                    ->where('date_arrivee', '<', $request->date_depart)
                    ->where('date_depart',  '>', $request->date_arrivee);
            });
        }

        // Filtre par nombre de personnes (adultes + enfants)
        $totalPersonnes = ($request->nb_adultes ?? 0) + ($request->nb_enfants ?? 0);
        if ($totalPersonnes > 0) {
            $query->where('nb_personnes_min', '<=', $totalPersonnes)
                ->where('nb_personnes_max', '>=', $totalPersonnes);
        }

        $chambres = $query->get();
        $saisonActive = Saison::active();

        return view('chambres.index', compact('chambres', 'saisonActive'));
    }

    /**
     * Detail d'une chambre
     * GET /chambres/{chambre}
     */
    public function show(Chambre $chambre, Request $request)
    {
        $chambre->load(['photos', 'tarifs.saison']);

        // Recuperation des parametres
        $dateArrivee = $request->date_arrivee ?? today()->format('Y-m-d');
        $dateDepart = $request->date_depart ?? today()->addDay()->format('Y-m-d');
        $nbAdultes = $request->nb_adultes ?? 2;
        $nbEnfants = $request->nb_enfants ?? 0;
        $nbBebes = $request->nb_bebes ?? 0;
        $nbNuits = Carbon::parse($dateArrivee)->diffInDays($dateDepart);

        // Tarif applicable
        $tarifActuel = $chambre->getTarifPourDate($dateArrivee);

        // Calcul du prix total
        $prixTotal = 0;
        if ($tarifActuel) {
            $prixTotal = $tarifActuel->calculerMontant($nbNuits, $nbAdultes, $nbEnfants, $nbBebes);
        }

        // Toutes les saisons avec leurs tarifs
        $saisons = Saison::with(['tarifs' => function ($q) use ($chambre) {
            $q->where('chambre_id', $chambre->id);
        }])->get();

        // Preparer les tarifs par saison pour JavaScript
        $tarifsParSaison = [];
        foreach ($chambre->tarifs as $tarif) {
            if ($tarif->saison) {
                $tarifsParSaison[$tarif->saison->nom] = [
                    'prix_nuit' => $tarif->prix_nuit,
                    'prix_personne' => $tarif->prix_personne,
                    'prix_enfant' => $tarif->prix_enfant ?? 100,
                ];
            }
        }

        // Recuperer les dates indisponibles pour le calendrier
        $datesIndisponibles = [];
        $reservations = $chambre->reservations()
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->get();
        
        foreach ($reservations as $reservation) {
            $start = Carbon::parse($reservation->date_arrivee);
            $end = Carbon::parse($reservation->date_depart);
            
            for ($date = $start->copy(); $date < $end; $date->addDay()) {
                $datesIndisponibles[] = $date->format('Y-m-d');
            }
        }

        return view('chambres.show', compact(
            'chambre',
            'tarifActuel',
            'saisons',
            'dateArrivee',
            'dateDepart',
            'nbAdultes',
            'nbEnfants',
            'nbBebes',
            'nbNuits',
            'prixTotal',
            'tarifsParSaison',
            'datesIndisponibles'
        ));
    }
    
}