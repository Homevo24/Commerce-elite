<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #111827; font-size: 12px; }
        h1 { margin: 0 0 6px; font-size: 20px; color: #001233; }
        .meta { margin: 0 0 14px; color: #4b5563; }
        .summary { margin: 12px 0 16px; padding: 10px; background: #eef2ff; border: 1px solid #c7d2fe; }
        .section-title { margin: 16px 0 6px; font-size: 13px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #e5e7eb; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #f9fafb; font-size: 11px; }
        .right { text-align: right; }
        .footer { margin-top: 18px; font-size: 11px; color: #6b7280; }
    </style>
</head>
<body>
    <h1>Liste de réapprovisionnement validée</h1>
    <p class="meta">
        Boutique : {{ $user->shop_name }}<br>
        Générée le : {{ $generatedAt->format('d/m/Y à H:i') }}
    </p>

    <div class="summary">
        <strong>Total produits validés :</strong> {{ $count }}<br>
        <strong>Quantité totale :</strong> {{ number_format($totalQuantity, 0, ',', ' ') }}<br>
        <strong>Coût total estimé :</strong> {{ number_format($estimatedCost, 0, ',', ' ') }} FCFA
    </div>

    @php
        $labels = [
            'urgent' => 'URGENT — Commander immédiatement',
            'high' => 'HAUTE PRIORITÉ — Cette semaine',
            'medium' => 'PRIORITÉ MOYENNE — Dans 15 jours',
            'low' => 'BASSE PRIORITÉ — Prochaine commande',
        ];
    @endphp

    @foreach($labels as $priority => $label)
        @if($grouped[$priority]->isNotEmpty())
            <p class="section-title">{{ $label }}</p>
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>SKU</th>
                        <th class="right">Stock actuel</th>
                        <th class="right">Qté recommandée</th>
                        <th>Unité</th>
                        <th class="right">Coût estimé</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($grouped[$priority] as $rec)
                        <tr>
                            <td>{{ $rec->product->name }}</td>
                            <td>{{ $rec->product->sku }}</td>
                            <td class="right">{{ number_format((float) $rec->product->stock_quantity, 0, ',', ' ') }}</td>
                            <td class="right">{{ number_format((float) $rec->recommended_quantity, 0, ',', ' ') }}</td>
                            <td>{{ $rec->product->unit }}</td>
                            <td class="right">
                                {{ number_format($rec->recommended_quantity * (float) $rec->product->purchase_price, 0, ',', ' ') }} FCFA
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endforeach

    <p class="footer">CommerceElite — Liste générée automatiquement depuis les recommandations validées.</p>
</body>
</html>
