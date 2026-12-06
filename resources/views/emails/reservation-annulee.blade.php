<!DOCTYPE html>
<html>

<head>
    <title>Réservation annulée</title>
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
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1 style="color: white; margin: 0;">{{ App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun') }}</h1>
        </div>
        <div class="content">
            <h1>Nous sommes désolés</h1>
            <p>Bonjour {{ $reservation->nom_client ?? $reservation->user->name }},</p>

            <p>Votre réservation pour la chambre <strong>{{ $reservation->chambre->nom }}</strong> a été <strong
                    style="color: red;">ANNULÉE</strong>.</p>

            @if ($reservation->notes)
                <p>Raison : {{ $reservation->notes }}</p>
            @endif

            <p>Si vous avez des questions, n'hésitez pas à nous contacter.</p>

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
