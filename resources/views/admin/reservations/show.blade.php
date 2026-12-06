@extends('layouts.admin')

@section('title', 'Détails de la réservation #' . $reservation->id)

@section('content')
    <div class="bg-white rounded-xl shadow p-6 max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-amber-900">Réservation #{{ $reservation->id }}</h1>
            <a href="{{ route('admin.reservations.index') }}" class="text-gray-600 hover:text-gray-800">
                ← Retour à la liste
            </a>
        </div>

        {{-- Statut --}}
        <div class="mb-6">
            @php
                $badge =
                    [
                        'en_attente' => 'bg-yellow-100 text-yellow-800',
                        'confirmee' => 'bg-green-100 text-green-800',
                        'annulee' => 'bg-red-100 text-red-800',
                        'terminee' => 'bg-gray-100 text-gray-600',
                    ][$reservation->statut] ?? 'bg-gray-100 text-gray-600';

                $label =
                    [
                        'en_attente' => 'En attente',
                        'confirmee' => 'Confirmée',
                        'annulee' => 'Annulée',
                        'terminee' => 'Terminée',
                    ][$reservation->statut] ?? $reservation->statut;
            @endphp
            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $badge }}">
                Statut : {{ $label }}
            </span>
        </div>

        {{-- Informations client --}}
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h2 class="font-semibold text-gray-700 mb-3">Informations client</h2>
            <div class="grid grid-cols-2 gap-4">
                @if ($reservation->user)
                    <div>
                        <p class="text-xs text-gray-500">Nom</p>
                        <p class="font-medium">{{ $reservation->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Email</p>
                        <p class="font-medium">{{ $reservation->user->email }}</p>
                    </div>
                    @if ($reservation->user->telephone)
                        <div>
                            <p class="text-xs text-gray-500">Téléphone</p>
                            <p class="font-medium">{{ $reservation->user->telephone }}</p>
                        </div>
                    @endif
                    @if ($reservation->user->nationalite)
                        <div>
                            <p class="text-xs text-gray-500">Nationalité</p>
                            <p class="font-medium">{{ $reservation->user->nationalite }}</p>
                        </div>
                    @endif
                @else
                    <div>
                        <p class="text-xs text-gray-500">Nom</p>
                        <p class="font-medium">{{ $reservation->nom_client ?? 'Non renseigné' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Email</p>
                        <p class="font-medium">{{ $reservation->email_client ?? 'Non renseigné' }}</p>
                    </div>
                    @if ($reservation->telephone_client)
                        <div>
                            <p class="text-xs text-gray-500">Téléphone</p>
                            <p class="font-medium">{{ $reservation->telephone_client }}</p>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        {{-- Informations chambre --}}
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h2 class="font-semibold text-gray-700 mb-3">Informations chambre</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Chambre</p>
                    <p class="font-medium">{{ $reservation->chambre->nom }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Capacité</p>
                    <p class="font-medium">
                        {{ $reservation->chambre->nb_personnes_min }}-{{ $reservation->chambre->nb_personnes_max }}
                        personnes
                    </p>
                </div>
            </div>
        </div>

        {{-- Détails du séjour --}}
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h2 class="font-semibold text-gray-700 mb-3">Détails du séjour</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Arrivée</p>
                    <p class="font-medium">{{ $reservation->date_arrivee->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Départ</p>
                    <p class="font-medium">{{ $reservation->date_depart->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Durée</p>
                    <p class="font-medium">{{ $reservation->nb_nuits }} nuit(s)</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Personnes</p>
                    <p class="font-medium">
                        {{ $reservation->nb_personnes }} adulte(s)
                        @if ($reservation->nb_enfants > 0)
                            + {{ $reservation->nb_enfants }} enfant(s)
                        @endif
                        @if ($reservation->nb_bebes > 0)
                            + {{ $reservation->nb_bebes }} bébé(s) gratuit
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Montant --}}
        <div class="bg-amber-50 rounded-lg p-4 mb-6">
            <div class="flex justify-between items-center">
                <span class="font-semibold text-amber-800">Montant total</span>
                <span class="text-2xl font-bold text-amber-800">
                    {{ number_format($reservation->montant_total, 0, ',', ' ') }} MAD
                </span>
            </div>
        </div>

        {{-- Notes --}}
        @if ($reservation->notes)
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <h2 class="font-semibold text-gray-700 mb-2">Notes</h2>
                <p class="text-gray-600">{{ $reservation->notes }}</p>
            </div>
        @endif

        {{-- Actions admin --}}
        <div class="flex justify-end space-x-3">
            @if ($reservation->statut === 'en_attente')
                <form action="{{ route('admin.reservations.confirmer', $reservation) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">
                        Confirmer la réservation
                    </button>
                </form>
            @endif

            @if (in_array($reservation->statut, ['en_attente', 'confirmee']))
                <form action="{{ route('admin.reservations.annuler', $reservation) }}" method="POST"
                    onsubmit="return confirm('Annuler cette réservation ?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                        Annuler
                    </button>
                </form>
            @endif

            @if ($reservation->statut === 'confirmee')
                <form action="{{ route('admin.reservations.terminer', $reservation) }}" method="POST"
                    onsubmit="return confirm('Marquer ce séjour comme terminé ?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition">
                        Terminer
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
