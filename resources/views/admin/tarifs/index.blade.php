@extends('layouts.admin')

@section('title', 'Gestion des tarifs')

@section('content')
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold text-amber-900 mb-6">Gestion des tarifs</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.tarifs.store') }}" class="bg-gray-50 p-4 rounded-lg mb-8">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <select name="chambre_id" required class="border rounded px-3 py-2">
                    <option value="">Chambre</option>
                    @foreach ($chambres as $chambre)
                        <option value="{{ $chambre->id }}">{{ $chambre->nom }}</option>
                    @endforeach
                </select>

                <select name="saison_id" required class="border rounded px-3 py-2">
                    <option value="">Saison</option>
                    @foreach ($saisons as $saison)
                        <option value="{{ $saison->id }}">{{ $saison->nom }}</option>
                    @endforeach
                </select>

                <input type="number" name="prix_nuit" placeholder="Prix / nuit" step="0.01" required
                    class="border rounded px-3 py-2">
                <input type="number" name="prix_personne" placeholder="Prix / personne (optionnel)" step="0.01"
                    class="border rounded px-3 py-2">

                <button type="submit" class="bg-amber-700 text-white px-4 py-2 rounded hover:bg-amber-800">
                    Enregistrer
                </button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-3 text-left">Chambre</th>
                        <th class="p-3 text-left">Saison</th>
                        <th class="p-3 text-right">Prix nuit</th>
                        <th class="p-3 text-right">Prix personne</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tarifs as $tarif)
                        <tr class="border-b">
                            <td class="p-3">{{ $tarif->chambre->nom }}</td>
                            <td class="p-3">{{ $tarif->saison->nom }}</td>
                            <td class="p-3 text-right font-semibold text-amber-600">
                                {{ number_format($tarif->prix_nuit, 0, ',', ' ') }} MAD</td>
                            <td class="p-3 text-right">
                                {{ $tarif->prix_personne ? number_format($tarif->prix_personne, 0, ',', ' ') . ' MAD' : '-' }}
                            </td>
                            <td class="p-3 text-center">
                                <form action="{{ route('admin.tarifs.destroy', $tarif) }}" method="POST"
                                    onsubmit="return confirm('Supprimer ce tarif ?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
