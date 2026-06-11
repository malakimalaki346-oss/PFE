@extends('layouts.admin')

@section('title', 'Gestion des chambres')

@section('content')
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-amber-900">Gestion des chambres</h1>
            <a href="{{ route('admin.chambres.create') }}"
                class="bg-amber-700 hover:bg-amber-800 text-white px-4 py-2 rounded-lg transition">
                + Nouvelle chambre
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Photo</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Nom</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Capacité</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Réservations</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($chambres as $chambre)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                @if ($chambre->photos->first())
                                    <img src="{{ Storage::url($chambre->photos->first()->chemin) }}"
                                        alt="{{ $chambre->nom }}" class="w-12 h-12 object-cover rounded">
                                @else
                                    <div
                                        class="w-12 h-12 bg-amber-100 rounded flex items-center justify-center text-amber-400">
                                        🛏
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium">{{ $chambre->nom }}</td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $chambre->nb_personnes_min }}-{{ $chambre->nb_personnes_max }} pers.</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                                    {{ $chambre->reservations_count }} rés.
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.chambres.edit', $chambre) }}"
                                        class="text-blue-600 hover:text-blue-800">éditer</a>
                                    <form action="{{ route('admin.chambres.destroy', $chambre) }}" method="POST"
                                        onsubmit="return confirm('Supprimer cette chambre ?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
