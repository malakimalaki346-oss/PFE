<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Calendrier des disponibilités - Riad</title>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 10px;
            }

            .no-print {
                display: none;
            }
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            padding: 15px;
            background: white;
        }

        .btn-print {
            background-color: #b45309;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .btn-print:hover {
            background-color: #92400e;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #b45309;
            padding-bottom: 10px;
        }

        .header h1 {
            color: #b45309;
            margin: 0 0 5px 0;
            font-size: 20px;
        }

        .header p {
            margin: 3px 0;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        th {
            background-color: #b45309;
            color: white;
            padding: 8px 4px;
            text-align: center;
            border: 1px solid #c2410c;
        }

        td {
            border: 1px solid #ddd;
            padding: 6px 3px;
            text-align: center;
            vertical-align: middle;
        }

        .chambre-nom {
            background-color: #fef3c7;
            font-weight: bold;
            text-align: left;
            font-size: 10px;
        }

        .disponible {
            background-color: #d1fae5;
            color: #065f46;
            font-weight: bold;
        }

        .indisponible {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .weekend {
            background-color: #fef3c7;
        }

        .aujourdhui {
            border: 2px solid #b45309;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 15px 0;
            font-size: 9px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 3px;
        }

        .legend-color.vert {
            background-color: #d1fae5;
            border: 1px solid #059669;
        }

        .legend-color.rouge {
            background-color: #fee2e2;
            border: 1px solid #dc2626;
        }

        .legend-color.jaune {
            background-color: #fef3c7;
            border: 1px solid #d97706;
        }

        .resume {
            background-color: #f3f4f6;
            padding: 10px;
            border-radius: 8px;
            margin: 15px 0;
            font-size: 10px;
            display: flex;
            justify-content: space-around;
        }

        .scrollable {
            overflow-x: auto;
        }

        .jour-semaine {
            font-weight: bold;
            font-size: 8px;
            display: block;
            color: #fff;
        }

        .date-num {
            font-size: 11px;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none;
            }

            table {
                font-size: 7px;
            }

            td,
            th {
                padding: 3px;
            }
        }
    </style>
</head>

<body>

    <button class="btn-print no-print" onclick="window.print()">🖨️ Imprimer / Sauvegarder en PDF</button>

    <div class="header">
        <h1><?php echo e(App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun')); ?></h1>
        <p><strong><?php echo e($mois->translatedFormat('F Y')); ?></strong></p>
        <p>Généré le <?php echo e($date_generation->format('d/m/Y à H:i')); ?></p>
    </div>

    <div class="legend">
        <div class="legend-item">
            <div class="legend-color vert"></div>
            <span>✓ Chambre disponible</span>
        </div>
        <div class="legend-item">
            <div class="legend-color rouge"></div>
            <span>✗ Chambre occupée</span>
        </div>
        <div class="legend-item">
            <div class="legend-color jaune"></div>
            <span>Week-end / Aujourd'hui</span>
        </div>
    </div>

    <div class="resume">
        <div> Légende : ✓ = Disponible | ✗ = Occupé</div>
        <div><?php echo e(count($calendrier)); ?> chambres | <?php echo e(count($dates)); ?> jours</div>
    </div>

    <div class="scrollable">
        <table>
            <thead>
                <tr>
                    <th width="120">Chambre</th>
                    <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="<?php echo e($date->isWeekend() ? 'weekend' : ''); ?>" width="35">
                            <div class="date-num"><?php echo e($date->format('d')); ?></div>
                            <span class="jour-semaine"><?php echo e($date->locale('fr')->isoFormat('ddd')); ?></span>
                        </th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $calendrier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="chambre-nom">
                            <?php echo e($item['chambre']->nom); ?><br>
                            <span style="font-size: 7px; color: #666;">
                                <?php echo e($item['chambre']->nb_personnes_min); ?>-<?php echo e($item['chambre']->nb_personnes_max); ?> pers.
                            </span>
                        </td>
                        <?php $__currentLoopData = $item['lignes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cell): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td
                                class="<?php echo e($cell['disponible'] ? 'disponible' : 'indisponible'); ?>

                            <?php echo e($cell['date']->isToday() ? 'aujourdhui' : ''); ?>">
                                <?php echo e($cell['disponible'] ? '✓' : '✗'); ?>

                            </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p><?php echo e(App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun')); ?> -
            <?php echo e(App\Models\Parametre::get('contact_adresse', 'Médina, Marrakech, Maroc')); ?></p>
        <p>Tel: <?php echo e(App\Models\Parametre::get('contact_telephone', '+212 566479838')); ?> | Email:
            <?php echo e(App\Models\Parametre::get('contact_email', 'riaddarzitoun@gmail.com')); ?></p>
        <p>Les disponibilités sont mises à jour en temps réel. Pour réserver, contactez-nous ou utilisez notre site.</p>
        <p>© <?php echo e(date('Y')); ?> Riad Dar Zitoun - Tous droits réservés</p>
    </div>

</body>

</html>
<?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/pdf/calendrier-imprimable.blade.php ENDPATH**/ ?>