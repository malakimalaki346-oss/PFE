@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Tableau de bord administrateur</h1>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-5 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Chambres</p>
                        <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Chambre::count() }}</p>
                    </div>
                    <i class="fas fa-bed text-3xl text-blue-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-5 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Reservations confirmees</p>
                        <p class="text-3xl font-bold text-gray-800">
                            {{ \App\Models\Reservation::where('statut', 'confirmee')->count() }}</p>
                    </div>
                    <i class="fas fa-check-circle text-3xl text-green-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-5 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">En attente</p>
                        <p class="text-3xl font-bold text-gray-800">
                            {{ \App\Models\Reservation::where('statut', 'en_attente')->count() }}</p>
                    </div>
                    <i class="fas fa-clock text-3xl text-yellow-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-5 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Chiffre d'affaires</p>
                        <p class="text-3xl font-bold text-gray-800">
                            {{ number_format(\App\Models\Reservation::where('statut', 'confirmee')->sum('montant_total'), 0, ',', ' ') }}
                            MAD</p>
                    </div>
                    <i class="fas fa-chart-line text-3xl text-purple-500"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Actions rapides -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Actions rapides</h2>
                <div class="space-y-3">
                    <a href="{{ route('admin.chambres.create') }}"
                        class="flex items-center gap-3 p-3 bg-amber-50 rounded-lg hover:bg-amber-100 transition">
                        <i class="fas fa-plus-circle text-amber-600"></i>
                        <span>Ajouter une chambre</span>
                    </a>
                    <a href="{{ route('admin.tarifs.index') }}"
                        class="flex items-center gap-3 p-3 bg-amber-50 rounded-lg hover:bg-amber-100 transition">
                        <i class="fas fa-tag text-amber-600"></i>
                        <span>Gerer les tarifs</span>
                    </a>
                    <a href="{{ route('admin.saisons.index') }}"
                        class="flex items-center gap-3 p-3 bg-amber-50 rounded-lg hover:bg-amber-100 transition">
                        <i class="fas fa-calendar-alt text-amber-600"></i>
                        <span>Gerer les saisons</span>
                    </a>
                    <a href="{{ route('admin.reservations.index') }}"
                        class="flex items-center gap-3 p-3 bg-amber-50 rounded-lg hover:bg-amber-100 transition">
                        <i class="fas fa-bookmark text-amber-600"></i>
                        <span>Gerer les reservations</span>
                    </a>
                    <a href="{{ route('admin.parametres.index') }}"
                        class="flex items-center gap-3 p-3 bg-amber-50 rounded-lg hover:bg-amber-100 transition">
                        <i class="fas fa-sliders-h text-amber-600"></i>
                        <span>Parametres du site</span>
                    </a>
                </div>
            </div>

            <!-- Dernieres reservations -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Dernieres reservations</h2>
                @foreach (\App\Models\Reservation::with('user', 'chambre')->latest()->limit(5)->get() as $reservation)
                    <div class="border-b py-3">
                        <div class="flex justify-between items-center">
                            <span class="font-medium">
                                @if ($reservation->user)
                                    {{ $reservation->user->name }}
                                @else
                                    {{ $reservation->nom_client ?? 'Client' }}
                                @endif
                            </span>
                            <span class="text-xs text-gray-400">{{ $reservation->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-sm text-gray-500">
                            <strong>{{ $reservation->chambre->nom }}</strong> -
                            Du {{ $reservation->date_arrivee->format('d/m/Y') }} au
                            {{ $reservation->date_depart->format('d/m/Y') }}
                            @if ($reservation->email_client)
                                <br><span class="text-xs text-gray-400">Email: {{ $reservation->email_client }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
