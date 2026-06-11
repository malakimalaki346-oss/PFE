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
        <h1> Riad Dar Zitoun</h1>
        <h2>Disponibilité des chambres</h2>
        <p><strong> Du {{ $date_debut->format('d/m/Y') }} au {{ $date_fin->format('d/m/Y') }}</strong></p>
        <p>{{ $nb_nuits }} nuit(s) | @if ($nb_personnes)
                {{ $nb_personnes }} personne(s)
            @else
                Toutes capacités
            @endif
        </p>
        <p>Généré le {{ $date_generation->format('d/m/Y à H:i') }}</p>
    </div>

    <div class="info-client">
        Ce document vous permet de visualiser les chambres disponibles pour vos dates.
        @auth
            Connecté en tant que : <strong>{{ auth()->user()->name }}</strong>
        @else
            <a href="{{ route('login') }}" style="color: #b45309;">Connectez-vous</a> pour réserver directement.
        @endauth
    </div>

    @if (count($disponibilites) > 0)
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
                @foreach ($disponibilites as $item)
                    @php $chambre = $item['chambre']; @endphp
                    <tr class="{{ $item['disponible'] && $item['capacite_ok'] ? 'disponible' : 'indisponible' }}">
                        <td>
                            <strong>{{ $chambre->nom }}</strong><br>
                            <small style="color: #666;">{{ Str::limit($chambre->description, 80) }}</small>
                        </td>
                        <td>
                            {{ $chambre->nb_personnes_min }}-{{ $chambre->nb_personnes_max }} personnes
                            @if ($nb_personnes)
                                @if ($item['capacite_ok'])
                                    <br><span style="color: #059669;">✓ Capacité OK</span>
                                @else
                                    <br><span style="color: #dc2626;">⚠ Capacité insuffisante</span>
                                @endif
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if ($item['disponible'] && $item['capacite_ok'])
                                <span class="badge-disponible">✓ DISPONIBLE</span>
                            @elseif(!$item['disponible'])
                                <span class="badge-indisponible">✗ OCCUPÉE</span>
                            @else
                                <span class="badge-indisponible">⚠ Non adaptée</span>
                            @endif
                        </td>
                        <td>
                            @if ($item['prix_nuit'])
                                <span class="prix">{{ number_format($item['prix_nuit'], 0, ',', ' ') }} MAD</span>
                                @if ($item['prix_personne'])
                                    <br><small>+ {{ number_format($item['prix_personne'], 0) }} MAD/personne</small>
                                @endif
                            @else
                                <span style="color: #999;">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($item['prix_total'] > 0)
                                <span class="prix"
                                    style="font-size: 14px;">{{ number_format($item['prix_total'], 0, ',', ' ') }}
                                    MAD</span>
                                <br><small>pour {{ $nb_nuits }} nuits</small>
                            @else
                                <span style="color: #999;">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($item['disponible'] && $item['capacite_ok'])
                                @auth
                                    <a href="{{ route('reservations.create', $chambre) }}?date_arrivee={{ $date_debut->format('Y-m-d') }}&date_depart={{ $date_fin->format('Y-m-d') }}&nb_personnes={{ $nb_personnes ?? $chambre->nb_personnes_min }}"
                                        style="background-color: #b45309; color: white; padding: 5px 12px; border-radius: 5px; text-decoration: none; font-size: 11px; display: inline-block;">
                                        Réserver
                                    </a>
                                @else
                                    <a href="{{ route('login') }}"
                                        style="background-color: #6c757d; color: white; padding: 5px 12px; border-radius: 5px; text-decoration: none; font-size: 11px; display: inline-block;">
                                        Connectez-vous
                                    </a>
                                @endauth
                            @else
                                <span style="color: #999;">Non disponible</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px; padding: 10px; background-color: #f3f4f6; border-radius: 8px;">
            <p style="margin: 0; font-size: 11px;">
                <strong> Résumé :</strong>
                Chambres disponibles :
                <strong>{{ collect($disponibilites)->where('disponible', true)->where('capacite_ok', true)->count() }}</strong>
                |
                Chambres occupées :
                <strong>{{ collect($disponibilites)->where('disponible', false)->count() }}</strong> |
                Total chambres : <strong>{{ count($disponibilites) }}</strong>
            </p>
        </div>
    @else
        <p style="text-align: center; padding: 40px;">Aucune chambre trouvée.</p>
    @endif

    <div class="footer">
        <p>Riad Dar Zitoun - Médina, Marrakech, Maroc</p>
        <p>📞 +212 566479830 | riadzitoun@gmail.com</p>
        <p>Ce document est généré automatiquement. Les disponibilités peuvent changer en temps réel.</p>
        <p>© {{ date('Y') }} Riad Dar Zitoun - Tous droits réservés</p>
    </div>

</body>

</html>
