<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class DisponibilitePdfController extends Controller
{
    /**
     * Affiche le formulaire de choix des dates
     */
    public function formulaire()
    {
        return view('pdf.formulaire-disponibilite');
    }

    /**
     * Génère le PDF de disponibilité des chambres
     */
    public function generer(Request $request)
    {
        // Vérifier si DomPDF est installé
        if (!class_exists('Barryvdh\DomPDF\Facade\Pdf')) {
            // Alternative : générer une vue HTML que l'utilisateur peut imprimer
            return $this->genererHtmlPrintable($request);
        }

        try {
            $validated = $request->validate([
                'date_debut' => 'required|date|after_or_equal:today',
                'date_fin' => 'required|date|after:date_debut',
                'nb_personnes' => 'nullable|integer|min:1',
            ]);

            $dateDebut = Carbon::parse($validated['date_debut']);
            $dateFin = Carbon::parse($validated['date_fin']);
            $nbNuits = $dateDebut->diffInDays($dateFin);
            $nbAdultes = $validated['nb_personnes'] ?? null;

            // Pour le calcul du prix, on considère 0 enfant et 0 bébé
            $nbEnfants = 0;
            $nbBebes = 0;

            $chambres = Chambre::with(['photos', 'tarifs.saison'])->get();

            $disponibilites = [];
            foreach ($chambres as $chambre) {
                $capaciteOk = true;
                if ($nbAdultes) {
                    $capaciteOk = ($nbAdultes >= $chambre->nb_personnes_min &&
                        $nbAdultes <= $chambre->nb_personnes_max);
                }

                $disponible = $chambre->isDisponible($dateDebut, $dateFin);

                $tarif = $chambre->getTarifPourDate($dateDebut);
                $prixTotal = 0;
                if ($tarif && $disponible) {
                    // ✅ Correction : passer 4 arguments
                    $prixTotal = $tarif->calculerMontant($nbNuits, $nbAdultes ?? 2, $nbEnfants, $nbBebes);
                }

                $disponibilites[] = [
                    'chambre' => $chambre,
                    'disponible' => $disponible,
                    'capacite_ok' => $capaciteOk,
                    'prix_total' => $prixTotal,
                    'prix_nuit' => $tarif ? $tarif->prix_nuit : null,
                    'prix_personne' => $tarif ? $tarif->prix_personne : null,
                    'tarif' => $tarif,
                ];
            }

            $data = [
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'nb_nuits' => $nbNuits,
                'nb_personnes' => $nbAdultes,
                'disponibilites' => $disponibilites,
                'date_generation' => now(),
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.disponibilite-chambres', $data);
            $pdf->setPaper('a4', 'landscape');

            return $pdf->download('disponibilite-chambres-' . $dateDebut->format('Y-m-d') . '.pdf');
        } catch (\Exception $e) {
            return $this->genererHtmlPrintable($request);
        }
    }

    /**
     * Alternative : Générer une page HTML imprimable
     */
    public function genererHtmlPrintable(Request $request)
    {
        $validated = $request->validate([
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin' => 'required|date|after:date_debut',
            'nb_personnes' => 'nullable|integer|min:1',
        ]);

        $dateDebut = Carbon::parse($validated['date_debut']);
        $dateFin = Carbon::parse($validated['date_fin']);
        $nbNuits = $dateDebut->diffInDays($dateFin);
        $nbAdultes = $validated['nb_personnes'] ?? null;

        $nbEnfants = 0;
        $nbBebes = 0;

        $chambres = Chambre::with(['photos', 'tarifs.saison'])->get();

        $disponibilites = [];
        foreach ($chambres as $chambre) {
            $capaciteOk = true;
            if ($nbAdultes) {
                $capaciteOk = ($nbAdultes >= $chambre->nb_personnes_min &&
                    $nbAdultes <= $chambre->nb_personnes_max);
            }

            $disponible = $chambre->isDisponible($dateDebut, $dateFin);

            $tarif = $chambre->getTarifPourDate($dateDebut);
            $prixTotal = 0;
            if ($tarif && $disponible) {
                // ✅ Correction : passer 4 arguments
                $prixTotal = $tarif->calculerMontant($nbNuits, $nbAdultes ?? 2, $nbEnfants, $nbBebes);
            }

            $disponibilites[] = [
                'chambre' => $chambre,
                'disponible' => $disponible,
                'capacite_ok' => $capaciteOk,
                'prix_total' => $prixTotal,
                'prix_nuit' => $tarif ? $tarif->prix_nuit : null,
                'prix_personne' => $tarif ? $tarif->prix_personne : null,
                'tarif' => $tarif,
            ];
        }

        $data = [
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'nb_nuits' => $nbNuits,
            'nb_personnes' => $nbAdultes,
            'disponibilites' => $disponibilites,
            'date_generation' => now(),
        ];

        // Retourner une vue HTML que l'utilisateur peut imprimer (Ctrl+P)
        return view('pdf.disponibilite-imprimable', $data);
    }

    /**
     * Génère le calendrier mensuel de disponibilité
     */
    public function calendrierMensuel(Request $request)
    {
        $validated = $request->validate([
            'mois' => 'required|date_format:Y-m',
        ]);

        $mois = Carbon::parse($validated['mois'] . '-01');
        $dateDebut = $mois->copy()->startOfMonth();
        $dateFin = $mois->copy()->endOfMonth();

        $chambres = Chambre::with('photos')->get();

        $dates = [];
        $current = $dateDebut->copy();
        while ($current <= $dateFin) {
            $dates[] = $current->copy();
            $current->addDay();
        }

        $calendrier = [];
        foreach ($chambres as $chambre) {
            $lignes = [];
            foreach ($dates as $date) {
                $disponible = $chambre->isDisponible($date, $date->copy()->addDay());
                $lignes[] = [
                    'date' => $date,
                    'disponible' => $disponible,
                ];
            }
            $calendrier[] = [
                'chambre' => $chambre,
                'lignes' => $lignes,
            ];
        }

        $data = [
            'mois' => $mois,
            'dates' => $dates,
            'calendrier' => $calendrier,
            'date_generation' => now(),
        ];

        if (class_exists('Barryvdh\DomPDF\Facade\Pdf')) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.calendrier-disponibilite', $data);
            $pdf->setPaper('a4', 'landscape');
            return $pdf->download('calendrier-' . $mois->format('Y-m') . '.pdf');
        }

        return view('pdf.calendrier-imprimable', $data);
    }
}
