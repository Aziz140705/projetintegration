<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contrat - {{ $contrat->num_contrat }}</title>
    <style>
        @page {
            margin: 1.2cm 1.5cm 1.2cm 1.5cm;  /* marges très réduites */
            size: A4 portrait;
        }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10.5pt;          /* taille de police plus petite */
            line-height: 1.28;          /* espacement entre lignes très serré */
            margin: 0;
            padding: 0;
        }
        h1 {
            font-size: 15pt;
            margin: 8px 0 12px;
            text-align: center;
        }
        .header {
            font-size: 9.5pt;
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .section {
            margin: 8px 0;              /* espacement vertical très réduit */
        }
        .parties {
            display: flex;
            justify-content: space-between;
            margin: 6px 0 10px;
        }
        .part {
            width: 48%;
            font-size: 10pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0;
            font-size: 9.8pt;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px 6px;
        }
        th {
            background: #f0f0f0;
            font-weight: bold;
        }
        .conditions li {
            margin: 2px 0;
        }
        .signature {
            margin-top: 30px;           /* réduit au minimum */
            display: flex;
            justify-content: space-between;
        }
        .sig-box {
            width: 48%;
            text-align: center;
            padding-top: 28px;
            border-top: 1px solid #000;
            font-size: 9.5pt;
        }
        .strong { font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        CONTRAT DE LOCATION DE BIEN MOBILIER – N° {{ $contrat->num_contrat }}  
        Approuvé le {{ $contrat->updated_at?->format('d/m/Y') }}
    </div>

    <h1>CONTRAT DE LOCATION</h1>

    <div class="section">
        <strong>Entre les soussignés :</strong>
        <div class="parties">
            <div class="part">
                <strong>Le Propriétaire :</strong><br>
                {{ $contrat->proprietaire->prenom ?? '' }} {{ $contrat->proprietaire->nom ?? '' }}<br>
                Tél. : {{ $contrat->proprietaire->telephone ?? '—' }}
            </div>
            <div class="part">
                <strong>Le Locataire :</strong><br>
                {{ $contrat->user->prenom ?? '' }} {{ $contrat->user->nom ?? '' }}<br>
                Tél. : {{ $contrat->user->telephone ?? '—' }}
            </div>
        </div>
    </div>

    <div class="section">
        <strong>Objet :</strong> Location du bien suivant :
        <table>
            <tr>
                <th>Désignation</th>
                <th>Type</th>
                <th>Ville</th>
                <th>Description</th>
            </tr>
            <tr>
                <td>{{ $contrat->bienMobil->titre ?? $contrat->bienMobil->type ?? '—' }}</td>
                <td>{{ $contrat->bienMobil->type ?? '—' }}</td>
                <td>{{ $contrat->bienMobil->ville ?? '—' }}</td>
                <td>{{ Str::limit($contrat->bienMobil->description ?? '—', 80) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <strong>Période :</strong>
        du <strong>{{ $contrat->date_deb?->format('d/m/Y') ?? '—' }}</strong>
        au <strong>{{ $contrat->date_fin?->format('d/m/Y') ?? '—' }}</strong>
        ({{ $contrat->date_deb && $contrat->date_fin ? $contrat->date_fin->diffInDays($contrat->date_deb) . ' jours' : '—' }})
    </div>

    <div class="section">
        <strong>Montant total :</strong> 
        <strong class="strong">{{ number_format($contrat->prix ?? 0, 0, ',', ' ') }} DT</strong><br>
        Payable avant prise de possession.
    </div>

    <div class="section">
        <strong>Conditions :</strong>
        <ul class="conditions" style="margin: 4px 0 4px 18px; padding-left: 0;">
            <li>Utilisation en bon père de famille</li>
            <li>État des lieux obligatoire (entrée/sortie)</li>
            <li>Dégradations à la charge du locataire</li>
            <li>Pas de sous-location sans accord écrit</li>
        </ul>
    </div>

    <div class="signature">
        <div class="sig-box">
            Fait à Tunis, le {{ now()->format('d/m/Y') }}<br>
            Le Propriétaire<br>
            ___________________________
        </div>
        <div class="sig-box">
            Fait à Tunis, le {{ now()->format('d/m/Y') }}<br>
            Le Locataire<br>
            ___________________________
        </div>
    </div>

</body>
</html>