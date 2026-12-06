@extends('layouts.app')

@section('title', 'Vérifier la disponibilité')

@section('content')
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-center mb-8">Vérifier la disponibilité</h1>

            <div class="bg-white rounded-xl shadow-lg p-6 md:p-8">
                <form action="{{ route('disponibilite.rechercher') }}" method="GET">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date d'arrivée</label>
                            <input type="date" name="date_arrivee" id="date_arrivee"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500"
                                value="{{ old('date_arrivee', date('Y-m-d')) }}" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date de départ</label>
                            <input type="date" name="date_depart" id="date_depart"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500"
                                value="{{ old('date_depart', date('Y-m-d', strtotime('+1 day'))) }}" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Adultes</label>
                            <input type="number" name="adultes" id="adultes" min="1"
                                value="{{ old('adultes', 2) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500">
                            <p class="text-xs text-gray-500 mt-1">2 adultes inclus. 150 MAD par adulte supplémentaire par
                                nuit</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Enfants (2-12 ans)</label>
                            <input type="number" name="enfants" id="enfants" min="0"
                                value="{{ old('enfants', 0) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500">
                            <p class="text-xs text-gray-500 mt-1">100 MAD par enfant par nuit</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bébés (0-2 ans)</label>
                            <input type="number" name="bebes" id="bebes" min="0" value="{{ old('bebes', 0) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500">
                            <p class="text-xs text-gray-500 mt-1">Gratuit</p>
                        </div>
                    </div>

                    <div id="prix_resultat"></div>

                    <input type="hidden" name="prix_total" id="prix_total_calc" value="0">

                    <div class="mt-6">
                        <button type="submit" class="w-full btn-primary py-3 text-white font-semibold text-lg">
                            Rechercher les chambres disponibles
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
