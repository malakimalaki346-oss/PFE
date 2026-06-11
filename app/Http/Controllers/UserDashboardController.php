<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $reservations = $user->reservations()->with('chambre')->latest()->get();

        $stats = [
            'total' => $reservations->count(),
            'actives' => $reservations->whereIn('statut', ['en_attente', 'confirmee'])->count(),
            'terminees' => $reservations->where('statut', 'terminee')->count(),
            'total_depense' => $reservations->where('statut', 'confirmee')->sum('montant_total'),
        ];

        return view('user.dashboard', compact('reservations', 'stats'));
    }
}
