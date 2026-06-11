<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Disponibilité des chambres - Riad</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #b45309;
        }

        .header h1 {
            color: #b45309;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header .sous-titre {
            color: #666;
            font-size: 12px;
        }

        .period-box {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .period-box .dates {
            font-size: 16px;
            font-weight: bold;
            color: #92400e;
        }

        .period-box .details {
            font-size: 11px;
            color: #78350f;
            margin-top: 5px;
        }

        .summary {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .summary-card {
            flex: 1;
            background: #f3f4f6;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
        }

        .summary-card .number {
            font-size: 22px;
            font-weight: bold;
            color: #b45309;
        }

        .summary-card .label {
            font-size: 10px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #b45309;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-size: 10px;
        }

        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        .chambre-nom {
            font-weight: bold;
            font-size: 12px;
            color: #1f2937;
        }

        .chambre-capacite {
            font-size: 9px;
            color: #6b7280;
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

        .capacite-ok {
            color: #059669;
            font-weight: bold;
        }

        .capacite-non {
            color: #dc2626;
        }

        .prix {
            font-weight: bold;
            color: #b45309;
            font-size: 12px;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: bold;
        }

        .badge-disponible {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-indisponible {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .btn-reserver {
            background-color: #b45309;
            color: white;
            padding: 4px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }

        .legend {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
            justify-content: center;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 9px;
        }

        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 4px;
        }

        .legend-color.vert {
            background-color: #d1fae5;
            border: 1px solid #059669;
        }

        .legend-color.rouge {
            background-color: #fee2e2;
            border: 1px solid #dc2626;
        }

        .photo-chambre {
            width: 50px;
            height: 40px;
            object-fit: cover;
            border-radius: 6px;
        }

        .dispo-stat {
            font-size: 20px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1> Riad - Disponibilité des chambres</h1>
        <div class="sous-titre">Document généré le {{ $date_generation->format('d/m/Y à H:i') }}</div>
    </div>

    <div class="period-box">
        <div class="dates">
            Du {{ $date_debut->format('d/m/Y') }} au {{ $date_fin->format('d/m/Y') }}
        </div>
        <div class="details">
            {{ $nb_nuits }} nuit(s) |
            @if ($nb_personnes)
                👥 {{ $nb_personnes }} personne(s)
            @else
                👥 Toutes capacités
            @endif
        </div>
    </div>

    <div class="summary">
        <div class="summary-card">
            <div class="number">{{ $disponibilites->where('disponible', true)->count() }}</div>
            <div class="label">Chambres disponibles</div>
        </div>
        <div class="summary-card">
            <div class="number">{{ $disponibilites->where('disponible', false)->count() }}</div>
            <div class="label">Chambres occupées</div>
        </div>
        <div class="summary-card">
            <div class="number">{{ $disponibilites->count() }}</div>
            <div class="label">Total chambres</div>
        </div>
    </div>

    <div class="legend">
        <div class="legend-item">
            <div class="legend-color vert"></div>
            <span>Chambre disponible</span>
        </div>
        <div class="legend-item">
            <div class="legend-color rouge"></div>
            <span>Chambre non disponible</span>
        </div>
    </div>

    @if ($disponibilites->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Chambre</th>
                    <th>Capacité</th>
                    <th>Disponibilité</th>
                    <th>Prix / nuit</th>
                    <th>Prix total estimé</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($disponibilites as $item)
                    @php $chambre = $item['chambre']; @endphp
                    <tr class="{{ $item['disponible'] && $item['capacite_ok'] ? '' : 'opacity-60' }}">
                        <td>
                            @if ($chambre->photos->first())
                                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(storage_path('app/public/' . $chambre->photos->first()->chemin))) }}"
                                    class="photo-chambre" onerror="this.style.display='none'">
                            @else
                                <span style="font-size: 24px;">🛏</span>
                            @endif
                        </td>
                        <td>
                            <div class="chambre-nom">{{ $chambre->nom }}</div>
                            <div class="chambre-capacite">{{ Str::limit($chambre->description, 50) }}</div>
                        </td>
                        <td>
                            {{ $chambre->nb_personnes_min }}-{{ $chambre->nb_personnes_max }} pers.
                            @if ($nb_personnes)
                                @if ($item['capacite_ok'])
                                    <div class="capacite-ok">✓ Capacité OK</div>
                                @else
                                    <div class="capacite-non">⚠ Capacité insuffisante</div>
                                @endif
                            @endif
                        </td>
                        <td class="dispo-stat">
                            @if ($item['disponible'] && $item['capacite_ok'])
                                <span class="badge badge-disponible">✓ DISPONIBLE</span>
                            @elseif(!$item['disponible'])
                                <span class="badge badge-indisponible">✗ OCCUPÉE</span>
                            @else
                                <span class="badge badge-indisponible">⚠ Non adaptée</span>
                            @endif
                        </td>
                        <td>
                            @if ($item['prix_nuit'])
                                <div class="prix">{{ number_format($item['prix_nuit'], 0, ',', ' ') }} MAD</div>
                                @if ($item['prix_personne'])
                                    <div style="font-size: 9px; color: #666;">
                                        +{{ number_format($item['prix_personne'], 0) }} MAD/pers</div>
                                @endif
                            @else
                                <span style="color: #999;">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($item['prix_total'] > 0)
                                <div class="prix" style="font-size: 13px;">
                                    {{ number_format($item['prix_total'], 0, ',', ' ') }} MAD</div>
                                <div style="font-size: 8px; color: #666;">pour {{ $nb_nuits }} nuits</div>
                            @else
                                <span style="color: #999;">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($item['disponible'] && $item['capacite_ok'])
                                <a href="{{ route('reservations.create', $chambre) }}?date_arrivee={{ $date_debut->format('Y-m-d') }}&date_depart={{ $date_fin->format('Y-m-d') }}&nb_personnes={{ $nb_personnes ?? $chambre->nb_personnes_min }}"
                                    class="btn-reserver" target="_blank">
                                    Réserver
                                </a>
                            @else
                                <span style="color: #999;">Non disponible</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            可能
        @else
            <p style="text-align: center; padding: 40px;">Aucune chambre trouvée.</p>
    @endif

    <div class="footer">
        <p>Riad - {{ $date_generation->format('Y') }} | Pour toute réservation, contactez-nous au +212 566479830</p>
        <p>Ce document est généré automatiquement. Les disponibilités peuvent changer en temps réel.</p>
    </div>

</body>

</html>
