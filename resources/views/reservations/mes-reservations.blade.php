@extends('layouts.app')

@section('title', 'Mes réservations')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Mes réservations</h1>
                <p class="text-gray-500 mt-1">Bonjour, {{ auth()->user()->name }}</p>
            </div>
            <a href="{{ route('chambres.index') }}" class="btn-primary px-5 py-2 text-white font-semibold">
                + Nouvelle réservation
            </a>
        </div>

        @if ($reservations->isEmpty())
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <i class="fas fa-calendar-alt text-6xl text-gray-300 mb-4"></i>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Aucune réservation</h2>
                <p class="text-gray-400 mb-6">Vous n'avez pas encore effectué de réservation.</p>
                <a href="{{ route('chambres.index') }}" class="btn-primary px-6 py-2 text-white font-semibold inline-block">
                    Découvrir nos chambres
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($reservations as $reservation)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="flex flex-col md:flex-row">
                            <div class="md:w-48 h-36 md:h-auto bg-gray-100">
                                @if ($reservation->chambre->photos->first())
                                    <img src="{{ Storage::url($reservation->chambre->photos->first()->chemin) }}"
                                        alt="{{ $reservation->chambre->nom }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fas fa-bed text-4xl text-gray-400"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 p-5">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-800">{{ $reservation->chambre->nom }}</h2>
                                        <p class="text-gray-400 text-sm">Réservation #{{ $reservation->id }}</p>
                                    </div>
                                    @php
                                        $badgeClass =
                                            $reservation->statut === 'confirmee'
                                                ? 'bg-green-100 text-green-700'
                                                : ($reservation->statut === 'en_attente'
                                                    ? 'bg-yellow-100 text-yellow-700'
                                                    : ($reservation->statut === 'annulee'
                                                        ? 'bg-red-100 text-red-700'
                                                        : 'bg-gray-100 text-gray-700'));
                                        $badgeLabel =
                                            $reservation->statut === 'confirmee'
                                                ? 'Confirmée'
                                                : ($reservation->statut === 'en_attente'
                                                    ? 'En attente'
                                                    : ($reservation->statut === 'annulee'
                                                        ? 'Annulée'
                                                        : 'Terminée'));
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $badgeClass }}">
                                        {{ $badgeLabel }}
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                                    <div>
                                        <p class="text-xs text-gray-400">Arrivée</p>
                                        <p class="font-semibold">{{ $reservation->date_arrivee->format('d/m/Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Départ</p>
                                        <p class="font-semibold">{{ $reservation->date_depart->format('d/m/Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Durée</p>
                                        <p class="font-semibold">{{ $reservation->nb_nuits }} nuit(s)</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Personnes</p>
                                        <p class="font-semibold">{{ $reservation->nb_personnes }}</p>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div>
                                        <span
                                            class="text-2xl font-bold text-amber-600">{{ number_format($reservation->montant_total, 0, ',', ' ') }}
                                            MAD</span>
                                        <span class="text-gray-400 text-sm ml-1">total estimé</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="{{ route('reservations.show', $reservation) }}"
                                            class="text-amber-600 border border-amber-300 px-3 py-1 rounded-lg text-sm hover:bg-amber-50 transition">
                                            Détails
                                        </a>
                                        @if ($reservation->statut === 'en_attente' && $reservation->date_arrivee->isFuture())
                                            <form method="POST" action="{{ route('reservations.annuler', $reservation) }}"
                                                onsubmit="return confirm('Annuler cette réservation ?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="text-red-600 border border-red-300 px-3 py-1 rounded-lg text-sm hover:bg-red-50 transition">
                                                    Annuler
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
