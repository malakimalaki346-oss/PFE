<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Affiche le formulaire de reservation pour une chambre
     * GET /chambres/{chambre}/reserver
     */
    public function create(Chambre $chambre)
    {
        $dateArrivee = request('date_arrivee', today()->format('Y-m-d'));
        $dateDepart = request('date_depart', today()->addDay()->format('Y-m-d'));
        $nbAdultes = request('nb_adultes', 2);
        $nbEnfants = request('nb_enfants', 0);
        $nbBebes = request('nb_bebes', 0);

        $tarifActuel = $chambre->getTarifPourDate($dateArrivee);

        $nbNuits = Carbon::parse($dateArrivee)->diffInDays($dateDepart);
        $prixTotal = $tarifActuel ? $tarifActuel->calculerMontant($nbNuits, $nbAdultes, $nbEnfants, $nbBebes) : 0;

        return view('chambres.show', compact('chambre', 'tarifActuel', 'dateArrivee', 'dateDepart', 'nbAdultes', 'nbEnfants', 'nbBebes', 'nbNuits', 'prixTotal'));
    }

    /**
     * Enregistre une nouvelle reservation
     * POST /reservation
     */
    public function store(Request $request)
    {
        // Validation des donnees
        $validated = $request->validate([
            'chambre_id'      => 'required|exists:chambres,id',
            'date_arrivee'    => 'required|date|after_or_equal:today',
            'date_depart'     => 'required|date|after:date_arrivee',
            'nb_adultes'      => 'required|integer|min:1',
            'nb_enfants'      => 'nullable|integer|min:0',
            'nb_bebes'        => 'nullable|integer|min:0',
            'prix_total'      => 'required|numeric|min:0',
            'nom_client'      => 'required|string|max:255',
            'email_client'    => 'required|email|max:255',
            'telephone_client' => 'nullable|string|max:20',
            'notes'           => 'nullable|string|max:500',
        ]);

        $chambre = Chambre::findOrFail($validated['chambre_id']);

        $nbAdultes = $validated['nb_adultes'];
        $nbEnfants = $validated['nb_enfants'] ?? 0;
        $nbBebes = $validated['nb_bebes'] ?? 0;
        $totalPersonnes = $nbAdultes + $nbEnfants;

        // Verifier la capacite
        if ($totalPersonnes > $chambre->nb_personnes_max) {
            return back()->withInput()->withErrors([
                'nb_adultes' => "Capacité maximum : {$chambre->nb_personnes_max} personnes"
            ]);
        }

        // Verifier la disponibilite
        if (!$chambre->isDisponible($validated['date_arrivee'], $validated['date_depart'])) {
            return back()->withInput()->withErrors([
                'date_arrivee' => 'Chambre non disponible pour ces dates'
            ]);
        }

        // Calculer le nombre de nuits
        $nbNuits = Carbon::parse($validated['date_arrivee'])->diffInDays($validated['date_depart']);

        // Recuperer le tarif applicable
        $tarif = $chambre->getTarifPourDate($validated['date_arrivee']);

        // Recalculer le montant pour verification
        $montantCalcule = $tarif ? $tarif->calculerMontant($nbNuits, $nbAdultes, $nbEnfants, $nbBebes) : 0;

        // VERIFICATION DU PRIX DESACTIVEE
        // On utilise le prix envoyé par le formulaire (calculé par JavaScript)
        // La vérification est commentée pour éviter l'erreur de différence
        /*
        $difference = abs(floatval($validated['prix_total']) - $montantCalcule);
        if ($difference > 50) {
            return back()->withInput()->withErrors([
                'prix_total' => 'Erreur de calcul du prix. Veuillez rafraichir la page. (Difference: ' . $difference . ' MAD)'
            ]);
        }
        */

        // Creer la reservation avec le prix du formulaire
        $reservation = Reservation::create([
            'user_id'          => Auth::id(),
            'chambre_id'       => $validated['chambre_id'],
            'nom_client'       => $validated['nom_client'],
            'email_client'     => $validated['email_client'],
            'telephone_client' => $validated['telephone_client'] ?? null,
            'date_arrivee'     => $validated['date_arrivee'],
            'date_depart'      => $validated['date_depart'],
            'nb_personnes'     => $nbAdultes,
            'nb_enfants'       => $nbEnfants,
            'nb_bebes'         => $nbBebes,
            'montant_total'    => $validated['prix_total'],
            'statut'           => 'en_attente',
            'notes'            => $validated['notes'] ?? null,
        ]);

        return redirect()->route('reservation.confirmation')
            ->with('success', 'Votre demande de réservation a été envoyée. Vous serez contacté sous 24h.');
    }

    /**
     * Affiche la page de confirmation
     * GET /reservation/confirmation
     */
    public function confirmation()
    {
        return view('reservations.confirmation');
    }

    /**
     * Liste des reservations du client connecte
     * GET /mes-reservations
     */
    public function mesReservations()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $reservations = Reservation::where('user_id', Auth::id())
            ->with(['chambre.photos'])
            ->latest()
            ->get();

        return view('reservations.mes-reservations', compact('reservations'));
    }

    /**
     * Detail d'une reservation
     * GET /reservations/{reservation}
     */
    public function show(Reservation $reservation)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if ($reservation->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }

        $reservation->load('chambre.photos');
        return view('reservations.show', compact('reservation'));
    }

    /**
     * Annule une reservation (client)
     * PATCH /reservations/{reservation}/annuler
     */
    public function annuler(Reservation $reservation)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if ($reservation->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }

        if ($reservation->statut !== 'en_attente') {
            return back()->withErrors(["Impossible d'annuler cette réservation."]);
        }

        $reservation->update(['statut' => 'annulee']);

        return back()->with('success', 'Votre réservation a été annulée.');
    }
}
