@extends('layouts.app')

@section('title', 'Mon tableau de bord')

@section('content')
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Mon tableau de bord</h1>
        <p class="text-gray-500 mb-8">Bienvenue, {{ auth()->user()->name }} !</p>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-5 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Mes réservations</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['total'] }}</p>
                    </div>
                    <i class="fas fa-bookmark text-3xl text-blue-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-5 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Réservations actives</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['actives'] }}</p>
                    </div>
                    <i class="fas fa-check-circle text-3xl text-green-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-5 border-l-4 border-gray-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Séjours terminés</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['terminees'] }}</p>
                    </div>
                    <i class="fas fa-history text-3xl text-gray-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-5 border-l-4 border-amber-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total dépensé</p>
                        <p class="text-3xl font-bold text-amber-600">
                            {{ number_format($stats['total_depense'], 0, ',', ' ') }} MAD</p>
                    </div>
                    <i class="fas fa-coins text-3xl text-amber-500"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Prochain séjour</h2>
                @php
                    $prochain = $reservations
                        ->whereIn('statut', ['en_attente', 'confirmee'])
                        ->where('date_arrivee', '>=', now())
                        ->first();
                @endphp
                @if ($prochain)
                    <div class="flex items-center gap-4">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden">
                            @if ($prochain->chambre->photos->first())
                                <img src="{{ Storage::url($prochain->chambre->photos->first()->chemin) }}" alt=""
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-2xl">🛏</div>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">{{ $prochain->chambre->nom }}</h3>
                            <p class="text-sm text-gray-500">{{ $prochain->date_arrivee->format('d/m/Y') }} →
                                {{ $prochain->date_depart->format('d/m/Y') }}</p>
                            <p class="text-sm text-amber-600 font-semibold">
                                {{ number_format($prochain->montant_total, 0, ',', ' ') }} MAD</p>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500">Aucun séjour prévu</p>
                    <a href="{{ route('chambres.index') }}"
                        class="inline-block mt-4 text-amber-600 hover:underline">Réserver maintenant →</a>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Actions rapides</h2>
                <div class="space-y-3">
                    <a href="{{ route('chambres.index') }}"
                        class="flex items-center gap-3 p-3 bg-amber-50 rounded-lg hover:bg-amber-100 transition">
                        <i class="fas fa-bed text-amber-600"></i>
                        <span>Réserver une chambre</span>
                    </a>
                    <a href="{{ route('reservations.mes-reservations') }}"
                        class="flex items-center gap-3 p-3 bg-amber-50 rounded-lg hover:bg-amber-100 transition">
                        <i class="fas fa-list text-amber-600"></i>
                        <span>Voir toutes mes réservations</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
