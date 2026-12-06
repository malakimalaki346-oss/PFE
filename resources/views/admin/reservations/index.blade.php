@extends('layouts.admin')

@section('title', 'Gestion des réservations')

@section('content')
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold text-amber-900 mb-6">Gestion des réservations</h1>

        {{-- Filtres --}}
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select name="statut" class="w-full border rounded-lg px-3 py-2">
                        <option value="">Tous</option>
                        <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente
                        </option>
                        <option value="confirmee" {{ request('statut') == 'confirmee' ? 'selected' : '' }}>Confirmée
                        </option>
                        <option value="annulee" {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                        <option value="terminee" {{ request('statut') == 'terminee' ? 'selected' : '' }}>Terminée</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                    <input type="date" name="date_debut" value="{{ request('date_debut') }}"
                        class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                    <input type="date" name="date_fin" value="{{ request('date_fin') }}"
                        class="w-full border rounded-lg px-3 py-2">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-amber-700 text-white px-4 py-2 rounded-lg hover:bg-amber-800 w-full">
                        Filtrer
                    </button>
                </div>
            </form>
        </div>

        {{-- Statistiques rapides --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-blue-50 rounded-lg p-3 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $stats['total'] ?? 0 }}</div>
                <div class="text-xs text-gray-600">Total réservations</div>
            </div>
            <div class="bg-yellow-50 rounded-lg p-3 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $stats['en_attente'] ?? 0 }}</div>
                <div class="text-xs text-gray-600">En attente</div>
            </div>
            <div class="bg-green-50 rounded-lg p-3 text-center">
                <div class="text-2xl font-bold text-green-600">{{ $stats['confirmees'] ?? 0 }}</div>
                <div class="text-xs text-gray-600">Confirmées</div>
            </div>
            <div class="bg-purple-50 rounded-lg p-3 text-center">
                <div class="text-2xl font-bold text-purple-600">{{ $stats['ce_mois'] ?? 0 }}</div>
                <div class="text-xs text-gray-600">Ce mois</div>
            </div>
        </div>

        {{-- Liste des réservations --}}
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">ID</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Client</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Chambre</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Dates</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Personnes</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600">Montant</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Statut</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($reservations as $reservation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">#{{ $reservation->id }}</td>
                            <td class="px-4 py-3">
                                @if ($reservation->user)
                                    <div class="font-medium text-gray-800">{{ $reservation->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $reservation->user->email }}</div>
                                @else
                                    <div class="font-medium text-gray-800">{{ $reservation->nom_client ?? 'Client' }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $reservation->email_client ?? 'Email non renseigné' }}</div>
                                    @if ($reservation->telephone_client)
                                        <div class="text-xs text-gray-400">Tél : {{ $reservation->telephone_client }}</div>
                                    @endif
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $reservation->chambre->nom }}</td>
                            <td class="px-4 py-3 text-sm">
                                <div>Arrivée: {{ $reservation->date_arrivee->format('d/m/Y') }}</div>
                                <div>Départ: {{ $reservation->date_depart->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $reservation->nb_nuits }} nuit(s)</div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $reservation->nb_personnes }} adulte(s)
                                @if ($reservation->nb_enfants > 0)
                                    <br><span class="text-xs">+ {{ $reservation->nb_enfants }} enfant(s)</span>
                                @endif
                                @if ($reservation->nb_bebes > 0)
                                    <br><span class="text-xs text-green-600">+ {{ $reservation->nb_bebes }} bébé(s)
                                        gratuit</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-amber-700">
                                {{ number_format($reservation->montant_total, 0, ',', ' ') }} MAD
                            </td>
                            <td class="px-4 py-3">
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
                                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('admin.reservations.show', $reservation) }}"
                                        class="text-blue-600 hover:text-blue-800" title="Voir">
                                        Voir
                                    </a>

                                    @if ($reservation->statut === 'en_attente')
                                        <form action="{{ route('admin.reservations.confirmer', $reservation) }}"
                                            method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-green-600 hover:text-green-800"
                                                title="Confirmer">
                                                Confirmer
                                            </button>
                                        </form>
                                    @endif

                                    @if (in_array($reservation->statut, ['en_attente', 'confirmee']))
                                        <form action="{{ route('admin.reservations.annuler', $reservation) }}"
                                            method="POST" class="inline"
                                            onsubmit="return confirm('Annuler cette réservation ?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-red-600 hover:text-red-800" title="Annuler">
                                                Annuler
                                            </button>
                                        </form>
                                    @endif

                                    @if ($reservation->statut === 'confirmee')
                                        <form action="{{ route('admin.reservations.terminer', $reservation) }}"
                                            method="POST" class="inline"
                                            onsubmit="return confirm('Marquer ce séjour comme terminé ?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-gray-600 hover:text-gray-800"
                                                title="Terminer">
                                                Terminer
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                Aucune réservation trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $reservations->links() }}
        </div>
    </div>
@endsection
