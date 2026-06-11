@extends('layouts.app')
@section('title', 'Réservation #' . $reservation->id)

@section('content')
    <div class="max-w-2xl mx-auto">

        <nav class="text-sm text-gray-500 mb-6">
            <a href="{{ route('reservations.mes-reservations') }}" class="hover:text-amber-700">
                Mes réservations
            </a>
            <span class="mx-2">›</span>
            <span>Réservation #{{ $reservation->id }}</span>
        </nav>

        @php $badge = $reservation->statut_badge; @endphp

        <div class="bg-white rounded-2xl shadow p-6">

            {{-- En-tête --}}
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
                <div>
                    <h1 class="text-2xl font-bold text-amber-900">Réservation #{{ $reservation->id }}</h1>
                    <p class="text-gray-400 text-sm">
                        Créée le {{ $reservation->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>
                <span class="px-4 py-1.5 rounded-full text-sm font-semibold {{ $badge['class'] }}">
                    {{ $badge['label'] }}
                </span>
            </div>

            {{-- Chambre --}}
            <div class="flex gap-4 mb-6">
                @if ($reservation->chambre->photos->first())
                    <img src="{{ Storage::url($reservation->chambre->photos->first()->chemin) }}" alt=""
                        class="w-24 h-24 object-cover rounded-xl">
                @endif
                <div>
                    <h2 class="font-bold text-amber-900 text-lg">{{ $reservation->chambre->nom }}</h2>
                    <p class="text-gray-500 text-sm">{{ Str::limit($reservation->chambre->description, 80) }}</p>
                </div>
            </div>

            {{-- Détails du séjour --}}
            <div class="grid grid-cols-2 gap-4 bg-amber-50 rounded-xl p-4 mb-6">
                <div>
                    <p class="text-xs text-amber-700 font-semibold uppercase tracking-wide mb-0.5">Arrivée</p>
                    <p class="font-bold text-gray-800">{{ $reservation->date_arrivee->format('d/m/Y') }}</p>
                    <p class="text-xs text-gray-500">{{ $reservation->date_arrivee->locale('fr')->isoFormat('dddd') }}</p>
                </div>
                <div>
                    <p class="text-xs text-amber-700 font-semibold uppercase tracking-wide mb-0.5">Départ</p>
                    <p class="font-bold text-gray-800">{{ $reservation->date_depart->format('d/m/Y') }}</p>
                    <p class="text-xs text-gray-500">{{ $reservation->date_depart->locale('fr')->isoFormat('dddd') }}</p>
                </div>
                <div>
                    <p class="text-xs text-amber-700 font-semibold uppercase tracking-wide mb-0.5">Durée</p>
                    <p class="font-bold text-gray-800">{{ $reservation->nb_nuits }} nuit(s)</p>
                </div>
                <div>
                    <p class="text-xs text-amber-700 font-semibold uppercase tracking-wide mb-0.5">Personnes</p>
                    <p class="font-bold text-gray-800">{{ $reservation->nb_personnes }}</p>
                </div>
            </div>

            {{-- Montant --}}
            <div class="flex justify-between items-center bg-amber-800 text-white rounded-xl px-5 py-4 mb-6">
                <span class="font-semibold">Montant total estimé</span>
                <span class="text-2xl font-bold">
                    {{ number_format($reservation->montant_total, 0, ',', ' ') }} MAD
                </span>
            </div>

            {{-- Notes --}}
            @if ($reservation->notes)
                <div class="bg-gray-50 rounded-xl p-4 mb-6">
                    <p class="text-xs font-semibold text-gray-500 mb-1">Notes / Demandes spéciales</p>
                    <p class="text-sm text-gray-700">{{ $reservation->notes }}</p>
                </div>
            @endif

            {{-- Actions --}}
            <div class="flex gap-3">
                <a href="{{ route('reservations.mes-reservations') }}"
                    class="flex-1 text-center border border-gray-300 hover:bg-gray-50 text-gray-700 py-2.5 rounded-xl text-sm font-medium transition">
                    ← Retour
                </a>
                @if ($reservation->peutEtreAnnulee())
                    <form method="POST" action="{{ route('reservations.annuler', $reservation) }}" class="flex-1"
                        onsubmit="return confirm('Annuler cette réservation ?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="w-full bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 py-2.5 rounded-xl text-sm font-medium transition">
                            Annuler la réservation
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
