<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Disponibilité des chambres - Riad</title>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 15px;
            }

            .no-print {
                display: none;
            }

            .page-break {
                page-break-before: always;
            }
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 20px;
            background: white;
        }

        .btn-print {
            background-color: #b45309;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .btn-print:hover {
            background-color: #92400e;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #b45309;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #b45309;
            margin: 0 0 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #b45309;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 11px;
        }

        td {
            border: 1px solid #ddd;
            padding: 10px;
            vertical-align: top;
        }

        .disponible {
            background-color: #d1fae5;
        }

        .indisponible {
            background-color: #fee2e2;
        }

        .badge-disponible {
            color: #065f46;
            font-weight: bold;
            display: inline-block;
            padding: 3px 8px;
            background-color: #d1fae5;
            border-radius: 20px;
        }

        .badge-indisponible {
            color: #991b1b;
            font-weight: bold;
            display: inline-block;
            padding: 3px 8px;
            background-color: #fee2e2;
            border-radius: 20px;
        }

        .prix {
            font-weight: bold;
            color: #b45309;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        .info-client {
            background-color: #fef3c7;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>

<body>

    <button class="btn-print no-print" onclick="window.print()"> Imprimer / Sauvegarder en PDF</button>

    <div class="header">
        <h1><?php echo e(App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun')); ?></h1>
        <h2>Disponibilité des chambres</h2>
        <p><strong> Du <?php echo e($date_debut->format('d/m/Y')); ?> au <?php echo e($date_fin->format('d/m/Y')); ?></strong></p>
        <p><?php echo e($nb_nuits); ?> nuit(s) | <?php if($nb_personnes): ?>
                <?php echo e($nb_personnes); ?> personne(s)
            <?php else: ?>
                Toutes capacités
            <?php endif; ?>
        </p>
        <p>Généré le <?php echo e($date_generation->format('d/m/Y à H:i')); ?></p>
    </div>

    <div class="info-client">
        Ce document vous permet de visualiser les chambres disponibles pour vos dates.
        Réservez directement en ligne sans créer de compte.
    </div>

    <?php if(count($disponibilites) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Chambre</th>
                    <th>Capacité</th>
                    <th>Disponibilité</th>
                    <th>Prix / nuit</th>
                    <th>Prix total estimé</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $disponibilites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $chambre = $item['chambre']; ?>
                    <tr class="<?php echo e($item['disponible'] && $item['capacite_ok'] ? 'disponible' : 'indisponible'); ?>">
                        <td>
                            <strong><?php echo e($chambre->nom); ?></strong><br>
                            <small style="color: #666;"><?php echo e(Str::limit($chambre->description, 80)); ?></small>
                        </td>
                        <td>
                            <?php echo e($chambre->nb_personnes_min); ?>-<?php echo e($chambre->nb_personnes_max); ?> personnes
                            <?php if($nb_personnes): ?>
                                <?php if($item['capacite_ok']): ?>
                                    <br><span style="color: #059669;">✓ Capacité OK</span>
                                <?php else: ?>
                                    <br><span style="color: #dc2626;">⚠ Capacité insuffisante</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: center;">
                            <?php if($item['disponible'] && $item['capacite_ok']): ?>
                                <span class="badge-disponible">✓ DISPONIBLE</span>
                            <?php elseif(!$item['disponible']): ?>
                                <span class="badge-indisponible">✗ OCCUPÉE</span>
                            <?php else: ?>
                                <span class="badge-indisponible">⚠ Non adaptée</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($item['prix_nuit']): ?>
                                <span class="prix"><?php echo e(number_format($item['prix_nuit'], 0, ',', ' ')); ?> MAD</span>
                                <?php if($item['prix_personne']): ?>
                                    <br><small>+ <?php echo e(number_format($item['prix_personne'], 0)); ?> MAD/personne</small>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="color: #999;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($item['prix_total'] > 0): ?>
                                <span class="prix"
                                    style="font-size: 14px;"><?php echo e(number_format($item['prix_total'], 0, ',', ' ')); ?>

                                    MAD</span>
                                <br><small>pour <?php echo e($nb_nuits); ?> nuits</small>
                            <?php else: ?>
                                <span style="color: #999;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($item['disponible'] && $item['capacite_ok']): ?>
                                <a href="<?php echo e(route('chambres.show', $chambre)); ?>?date_arrivee=<?php echo e($date_debut->format('Y-m-d')); ?>&date_depart=<?php echo e($date_fin->format('Y-m-d')); ?>&nb_adultes=<?php echo e($nb_personnes ?? $chambre->nb_personnes_min); ?>&nb_enfants=0&nb_bebes=0"
                                    style="background-color: #b45309; color: white; padding: 5px 12px; border-radius: 5px; text-decoration: none; font-size: 11px; display: inline-block;">
                                    Réserver
                                </a>
                            <?php else: ?>
                                <span style="color: #999;">Non disponible</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

        <div style="margin-top: 20px; padding: 10px; background-color: #f3f4f6; border-radius: 8px;">
            <p style="margin: 0; font-size: 11px;">
                <strong> Résumé :</strong>
                Chambres disponibles :
                <strong><?php echo e(collect($disponibilites)->where('disponible', true)->where('capacite_ok', true)->count()); ?></strong>
                |
                Chambres occupées :
                <strong><?php echo e(collect($disponibilites)->where('disponible', false)->count()); ?></strong> |
                Total chambres : <strong><?php echo e(count($disponibilites)); ?></strong>
            </p>
        </div>
    <?php else: ?>
        <p style="text-align: center; padding: 40px;">Aucune chambre trouvée.</p>
    <?php endif; ?>

    <div class="footer">
        <p><?php echo e(App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun')); ?> -
            <?php echo e(App\Models\Parametre::get('contact_adresse', 'Médina, Marrakech, Maroc')); ?></p>
        <p>Tel: <?php echo e(App\Models\Parametre::get('contact_telephone', '+212 566479838')); ?> | Email:
            <?php echo e(App\Models\Parametre::get('contact_email', 'riaddarzitoun@gmail.com')); ?></p>
        <p>Ce document est généré automatiquement. Les disponibilités peuvent changer en temps réel.</p>
        <p>© <?php echo e(date('Y')); ?> Riad Dar Zitoun - Tous droits réservés</p>
    </div>

</body>

</html>
<?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/pdf/disponibilite-imprimable.blade.php ENDPATH**/ ?>