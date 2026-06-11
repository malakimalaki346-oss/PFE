@extends('layouts.app')
@section('title', 'Réserver')
@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold text-amber-900 mb-4">Réserver : {{ $chambre->nom }}</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('reservations.store') }}">
            @csrf
            <input type="hidden" name="chambre_id" value="{{ $chambre->id }}">

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Date d'arrivée</label>
                    <input type="date" name="date_arrivee" value="{{ old('date_arrivee', $dateArrivee) }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Date de départ</label>
                    <input type="date" name="date_depart" value="{{ old('date_depart', $dateDepart) }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Nombre de personnes ({{ $chambre->nb_personnes_min }}–{{ $chambre->nb_personnes_max }})
                </label>
                <input type="number" name="nb_personnes" value="{{ old('nb_personnes', 1) }}"
                    min="{{ $chambre->nb_personnes_min }}" max="{{ $chambre->nb_personnes_max }}"
                    class="w-full border rounded px-3 py-2" required>
            </div>

            @if ($tarif)
                <div class="bg-amber-50 border border-amber-200 rounded p-4 mb-4">
                    <p class="font-medium text-amber-900">Tarif : {{ number_format($tarif->prix_nuit, 2) }} MAD / nuit</p>
                    @if ($tarif->prix_personne)
                        <p class="text-sm text-amber-700">+ {{ number_format($tarif->prix_personne, 2) }} MAD / personne /
                            nuit</p>
                    @endif
                </div>
            @endif

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Notes (optionnel)</label>
                <textarea name="notes" rows="3" class="w-full border rounded px-3 py-2"
                    placeholder="Demandes spéciales, heure d'arrivée...">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="w-full bg-amber-700 text-white py-3 rounded-lg font-bold hover:bg-amber-800">
                Confirmer la réservation
            </button>
        </form>
    </div>
@endsection
