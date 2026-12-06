@extends('layouts.app')

@section('title', 'Réservation envoyée')

@section('content')
    <div class="max-w-2xl mx-auto text-center py-12">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            <i class="fas fa-check-circle text-4xl mb-2"></i>
            <h1 class="text-2xl font-bold">Réservation envoyée avec succès !</h1>
        </div>

        <p class="text-gray-600 mb-4">
            Votre demande a bien été prise en compte. Un administrateur va l'étudier et vous contactera
            sous 24h par email ou téléphone pour confirmer votre réservation.
        </p>

        <div class="bg-amber-50 rounded-lg p-4 mb-6 text-left">
            <h3 class="font-semibold mb-2">Informations importantes :</h3>
            <ul class="text-sm text-gray-600 space-y-1">
                <li> Vous recevrez une confirmation sous 24h</li>
                <li> Le paiement se fera à votre arrivée au riad</li>
                <li> En cas d'absence de réponse, contactez-nous au
                    {{ App\Models\Parametre::get('contact_telephone', '+212 566 479 838') }}
                </li>
            </ul>
        </div>

        <a href="{{ route('home') }}" class="btn-primary px-6 py-2 text-white rounded-lg">
            Retour à l'accueil
        </a>
    </div>
@endsection
