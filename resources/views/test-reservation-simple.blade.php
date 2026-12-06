<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test Réservation Simple</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Test Réservation Simple</h2>
            
            <form method="POST" action="{{ url('/reservation') }}" id="testForm">
                @csrf
                <input type="hidden" name="chambre_id" value="1">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                    <input type="text" name="nom_client" value="Test User" required
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email_client" value="test@test.com" required
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                    <input type="tel" name="telephone_client" value="0612345678"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date d'arrivée *</label>
                    <input type="date" name="date_arrivee" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date de départ *</label>
                    <input type="date" name="date_depart" value="{{ date('Y-m-d', strtotime('+2 days')) }}" required
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Adultes *</label>
                    <input type="number" name="nb_adultes" value="2" min="1" required
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Enfants (2-12 ans)</label>
                    <input type="number" name="nb_enfants" value="0" min="0"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bébés (0-2 ans)</label>
                    <input type="number" name="nb_bebes" value="0" min="0"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="notes" rows="2" class="w-full border rounded-lg px-4 py-2"
                        placeholder="Précisions...">Test automatique</textarea>
                </div>
                
                <input type="hidden" name="prix_total" id="prix_total" value="800">
                
                <button type="submit" 
                    class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 rounded-lg transition">
                    TESTER LA RÉSERVATION
                </button>
            </form>
            
            <div class="mt-6 p-4 bg-gray-100 rounded-lg">
                <p class="text-sm text-gray-600">
                    <strong>URL du formulaire:</strong> {{ url('/reservation') }}<br>
                    <strong>Token CSRF:</strong> {{ csrf_token() }}
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // Debug - voir si le formulaire est soumis
        const form = document.getElementById('testForm');
        form.addEventListener('submit', function(e) {
            console.log('Formulaire soumis !');
            console.log('Donnees:', {
                nom: document.querySelector('input[name="nom_client"]').value,
                email: document.querySelector('input[name="email_client"]').value,
                arrivee: document.querySelector('input[name="date_arrivee"]').value,
                depart: document.querySelector('input[name="date_depart"]').value
            });
        });
    </script>
</body>
</html>