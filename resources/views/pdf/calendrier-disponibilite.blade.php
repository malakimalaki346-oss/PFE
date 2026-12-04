<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Calendrier des disponibilités - {{ $mois->format('F Y') }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9px;
            padding: 15px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #b45309;
            font-size: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #b45309;
            color: white;
            padding: 6px;
            font-size: 8px;
            text-align: center;
        }

        td {
            border: 1px solid #e5e7eb;
            padding: 4px;
            text-align: center;
        }

        .chambre-nom {
            font-weight: bold;
            text-align: left;
            background-color: #fef3c7;
        }

        .disponible {
            background-color: #d1fae5;
            color: #065f46;
        }

        .indisponible {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .weekend {
            background-color: #fef3c7;
        }

        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 8px;
        }

        .legend {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1> Calendrier des disponibilités</h1>
        <p>{{ $mois->format('F Y') }} | Généré le {{ $date_generation->format('d/m/Y') }}</p>
    </div>

    <div class="legend">
        <span> Vert = Disponible</span>
        <span> Rouge = Occupé</span>
    </div>

    <table>
        <thead>
            <tr>
                <th width="120">Chambre</th>
                @foreach ($dates as $date)
                    <th width="30" class="{{ $date->isWeekend() ? 'weekend' : '' }}">
                        {{ $date->format('d') }}<br>
                        <span style="font-size: 7px;">{{ $date->locale('fr')->isoFormat('ddd') }}</span>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($calendrier as $item)
                <tr>
                    <td class="chambre-nom">{{ $item['chambre']->nom }}<br>
                        <span
                            style="font-size: 7px;">{{ $item['chambre']->nb_personnes_min }}-{{ $item['chambre']->nb_personnes_max }}
                            pers.</span>
                    </td>
                    @foreach ($item['lignes'] as $cell)
                        <td class="{{ $cell['disponible'] ? 'disponible' : 'indisponible' }}">
                            {{ $cell['disponible'] ? '✓' : '✗' }}
                        </td>
                    @endforeach
    </table>
    @endforeach
    </tbody>
    </table>

    <div class="footer">
        <p>Légende : ✓ = Chambre disponible | ✗ = Chambre occupée</p>
        <p>Riad - Contact : +212 566479838</p>
    </div>

</body>

</html>
