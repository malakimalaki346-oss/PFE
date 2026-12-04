<!DOCTYPE html>
<html>

<head>
    <title>Reservation confirmee</title>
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
            <h1 style="color: white; margin: 0;"><?php echo e(App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun')); ?></h1>
        </div>
        <div class="content">
            <h1>Felicitation !</h1>
            <p>Bonjour <?php echo e($reservation->nom_client ?? $reservation->user->name); ?>,</p>

            <p>Votre reservation pour la chambre <strong><?php echo e($reservation->chambre->nom); ?></strong> a ete <strong
                    style="color: green;">CONFIRMEE</strong>.</p>

            <div class="details">
                <h3>Details de votre sejour :</h3>
                <ul>
                    <li>Arrivee : <?php echo e($reservation->date_arrivee->format('d/m/Y')); ?></li>
                    <li>Depart : <?php echo e($reservation->date_depart->format('d/m/Y')); ?></li>
                    <li>Nombre de nuits : <?php echo e($reservation->nb_nuits); ?></li>
                    <li>Adultes : <?php echo e($reservation->nb_personnes); ?></li>
                    <?php if($reservation->nb_enfants > 0): ?>
                        <li>Enfants : <?php echo e($reservation->nb_enfants); ?></li>
                    <?php endif; ?>
                    <?php if($reservation->nb_bebes > 0): ?>
                        <li>Bebes : <?php echo e($reservation->nb_bebes); ?> (gratuit)</li>
                    <?php endif; ?>
                    <li>Montant total : <?php echo e(number_format($reservation->montant_total, 0, ',', ' ')); ?> MAD</li>
                </ul>
            </div>

            <p>Le paiement se fera a votre arrivee au riad.</p>

            <p>Nous avons hate de vous accueillir !</p>

            <p>Cordialement,<br>L'equipe du Riad Dar Zitoun</p>
        </div>
        <div class="footer">
            <p><?php echo e(App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun')); ?> -
                <?php echo e(App\Models\Parametre::get('contact_adresse', 'Medina, Marrakech, Maroc')); ?></p>
            <p>Tel: <?php echo e(App\Models\Parametre::get('contact_telephone', '+212 566 479 838')); ?> | Email:
                <?php echo e(App\Models\Parametre::get('contact_email', 'riaddarzitoun@gmail.com')); ?></p>
        </div>
    </div>
</body>

</html>
<?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/emails/reservation-confirmee.blade.php ENDPATH**/ ?>