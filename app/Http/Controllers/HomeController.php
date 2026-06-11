<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Reservation;
use App\Models\Saison;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $chambresEnVedette = Chambre::with('photos')->take(3)->get();
        $saisonActive = Saison::active();

        $stats = [
            'chambres' => Chambre::count(),
            'reservations' => Reservation::where('statut', 'confirmee')->count(),
            'clients_satisfaits' => 350,
            'annees_experience' => 15,
        ];

        return view('home', compact('chambresEnVedette', 'saisonActive', 'stats'));
    }
}
