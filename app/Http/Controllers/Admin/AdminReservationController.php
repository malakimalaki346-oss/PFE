<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Mail\ReservationConfirmeeMail;
use App\Mail\ReservationAnnuleeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdminReservationController extends Controller
{
    /**
     * Liste toutes les réservations avec filtres
     * GET /admin/reservations
     */
    public function index(Request $request)
    {
        $query = Reservation::with(['user', 'chambre.photos'])->latest();

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par chambre
        if ($request->filled('chambre_id')) {
            $query->where('chambre_id', $request->chambre_id);
        }

        // Filtre par période
        if ($request->filled('date_debut')) {
            $query->where('date_arrivee', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->where('date_arrivee', '<=', $request->date_fin);
        }

        $reservations = $query->paginate(15);

        // Statistiques rapides pour le tableau de bord
        $stats = [
            'total'      => Reservation::count(),
            'en_attente' => Reservation::where('statut', Reservation::STATUT_EN_ATTENTE)->count(),
            'confirmees' => Reservation::where('statut', Reservation::STATUT_CONFIRMEE)->count(),
            'ce_mois'    => Reservation::whereMonth('created_at', now()->month)->count(),
        ];

        return view('admin.reservations.index', compact('reservations', 'stats'));
    }

    /**
     * Détail d'une réservation
     * GET /admin/reservations/{reservation}
     */
    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'chambre.photos']);
        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Confirme une réservation et envoie un email au client
     * PATCH /admin/reservations/{reservation}/confirmer
     */
    public function confirmer(Reservation $reservation)
    {
        if ($reservation->statut !== Reservation::STATUT_EN_ATTENTE) {
            return back()->withErrors(['Cette reservation ne peut pas etre confirmee.']);
        }

        $reservation->update(['statut' => Reservation::STATUT_CONFIRMEE]);

        // IMPORTANT: Envoyer email uniquement au client (email_client)
        // Ne pas envoyer à l'admin
        $clientEmail = $reservation->email_client;

        if ($clientEmail) {
            try {
                Mail::to($clientEmail)->send(new ReservationConfirmeeMail($reservation));
                Log::info('Email de confirmation envoyé à: ' . $clientEmail . ' pour la réservation #' . $reservation->id);
            } catch (\Exception $e) {
                Log::error('Erreur envoi email confirmation: ' . $e->getMessage());
            }
        } else {
            Log::warning('Pas d\'email client pour la réservation #' . $reservation->id);
        }

        return back()->with('success', "Reservation #{$reservation->id} confirmee et email envoye au client !");
    }

    /**
     * Annule une réservation (admin) et envoie un email au client
     * PATCH /admin/reservations/{reservation}/annuler
     */
    public function annuler(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'raison' => ['nullable', 'string', 'max:500'],
        ]);

        $reservation->update([
            'statut' => Reservation::STATUT_ANNULEE,
            'notes'  => $reservation->notes . "\n[Admin] Annulee : " . ($validated['raison'] ?? 'Aucune raison.'),
        ]);

        // IMPORTANT: Envoyer email uniquement au client (email_client)
        $clientEmail = $reservation->email_client;

        if ($clientEmail) {
            try {
                Mail::to($clientEmail)->send(new ReservationAnnuleeMail($reservation));
                Log::info('Email d\'annulation envoyé à: ' . $clientEmail . ' pour la réservation #' . $reservation->id);
            } catch (\Exception $e) {
                Log::error('Erreur envoi email annulation: ' . $e->getMessage());
            }
        } else {
            Log::warning('Pas d\'email client pour la réservation #' . $reservation->id);
        }

        return back()->with('success', "Reservation #{$reservation->id} annulee et email envoye au client !");
    }

    /**
     * Marque une réservation comme terminée
     * PATCH /admin/reservations/{reservation}/terminer
     */
    public function terminer(Reservation $reservation)
    {
        $reservation->update(['statut' => Reservation::STATUT_TERMINEE]);
        return back()->with('success', "Reservation #{$reservation->id} marquee comme terminee.");
    }
}
