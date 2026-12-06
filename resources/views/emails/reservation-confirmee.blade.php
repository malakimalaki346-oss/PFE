<!DOCTYPE html>
<html>

<head>
    <title>Réservation confirmée</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: #f59e0b;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .content {
            padding: 20px;
        }

        .footer {
            background: #f3f4f6;
            padding: 10px;
            text-align: center;
            font-size: 12px;
        }

        h1 {
            color: #f59e0b;
        }

        .details {
            background: #fef3c7;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1 style="color: white; margin: 0;">{{ App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun') }}</h1>
        </div>
        <div class="content">
            <h1>Félicitations !</h1>
            <p>Bonjour {{ $reservation->nom_client ?? $reservation->user->name }},</p>

            <p>Votre réservation pour la chambre <strong>{{ $reservation->chambre->nom }}</strong> a été <strong
                    style="color: green;">CONFIRMÉE</strong>.</p>

            <div class="details">
                <h3>Détails de votre séjour :</h3>
                <ul>
                    <li>Arrivée : {{ $reservation->date_arrivee->format('d/m/Y') }}</li>
                    <li>Départ : {{ $reservation->date_depart->format('d/m/Y') }}</li>
                    <li>Nombre de nuits : {{ $reservation->nb_nuits }}</li>
                    <li>Adultes : {{ $reservation->nb_personnes }}</li>
                    @if ($reservation->nb_enfants > 0)
                        <li>Enfants : {{ $reservation->nb_enfants }}</li>
                    @endif
                    @if ($reservation->nb_bebes > 0)
                        <li>Bébés : {{ $reservation->nb_bebes }} (gratuit)</li>
                    @endif
                    <li>Montant total : {{ number_format($reservation->montant_total, 0, ',', ' ') }} MAD</li>
                </ul>
            </div>

            <p>Le paiement se fera à votre arrivée au riad.</p>

            <p>Nous avons hâte de vous accueillir !</p>

            <p>Cordialement,<br>L'équipe du Riad Dar Zitoun</p>
        </div>
        <div class="footer">
            <p>{{ App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun') }} -
                {{ App\Models\Parametre::get('contact_adresse', 'Médina, Marrakech, Maroc') }}</p>
            <p>Tél : {{ App\Models\Parametre::get('contact_telephone', '+212 566 479 838') }} | Email:
                {{ App\Models\Parametre::get('contact_email', 'riaddarzitoun@gmail.com') }}</p>
        </div>
    </div>
</body>

</html>
