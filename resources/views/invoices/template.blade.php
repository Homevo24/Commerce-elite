<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Facture {{ $sale->invoice_number }}</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
        color: #1a1a1a;
        line-height: 1.5;
        padding: 30px 35px;
    }
    .header { width: 100%; margin-bottom: 24px; }
    .header-left { float: left; width: 55%; }
    .header-right { float: right; width: 40%; text-align: right; }
    .shop-name { font-size: 18px; font-weight: bold; color: #001233; margin-bottom: 4px; }
    .shop-info { font-size: 10px; color: #555; line-height: 1.8; }
    .invoice-label { font-size: 26px; font-weight: bold; color: #001233; letter-spacing: 2px; }
    .invoice-number { font-size: 13px; font-weight: bold; color: #333; margin-top: 4px; }
    .invoice-date { font-size: 10px; color: #666; margin-top: 3px; }
    .clearfix { clear: both; }
    hr.divider { border: none; border-top: 2px solid #001233; margin: 18px 0; }
    hr.divider-light { border: none; border-top: 1px solid #e0e0e0; margin: 12px 0; }
    table.items {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 16px;
    }
    table.items thead tr {
        background-color: #001233;
        color: #ffffff;
    }
    table.items thead th {
        padding: 8px 10px;
        text-align: left;
        font-size: 10px;
        font-weight: bold;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    table.items thead th.right { text-align: right; }
    table.items tbody tr { border-bottom: 1px solid #f0f0f0; }
    table.items tbody tr:nth-child(even) { background-color: #f8f9fb; }
    table.items tbody td { padding: 8px 10px; font-size: 11px; }
    table.items tbody td.right { text-align: right; }
    .totals-block { width: 45%; float: right; margin-top: 4px; }
    .totals-row { display: flex; justify-content: space-between; padding: 4px 0; font-size: 11px; }
    .totals-row.grand { font-size: 13px; font-weight: bold; color: #001233; border-top: 2px solid #001233; padding-top: 8px; margin-top: 4px; }
    .badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: bold;
    }
    .badge-paid { background: #d1fae5; color: #065f46; }
    .badge-partial { background: #fef3c7; color: #C1440E; }
    .badge-pending { background: #fee2e2; color: #991b1b; }
    .payment-info { margin-top: 8px; font-size: 10px; color: #555; }
    .footer {
        margin-top: 36px;
        text-align: center;
        font-size: 10px;
        color: #888;
        border-top: 1px solid #e0e0e0;
        padding-top: 12px;
    }
    .footer-brand { font-weight: bold; color: #001233; font-size: 11px; }

    /* ── Mobile (écran) : reçu compact, sans impacter le desktop/PDF ── */
    @media screen and (max-width: 640px) {
        body { padding: 14px 14px; font-size: 12px; }

        .header-left, .header-right { float: none; width: 100%; text-align: left; }
        .header-right { margin-top: 10px; }

        .shop-name { font-size: 16px; }
        .invoice-label { font-size: 18px; letter-spacing: 1px; }
        .invoice-number { font-size: 12px; }

        hr.divider { margin: 14px 0; }
        hr.divider-light { margin: 10px 0; }

        /* Articles : présentation "carte" (thead masqué) */
        table.items { margin-bottom: 12px; }
        table.items thead { display: none; }
        table.items tbody tr {
            display: block;
            border: 1px solid #eef0f2;
            border-radius: 10px;
            margin-bottom: 10px;
            overflow: hidden;
            background: #fff;
        }
        table.items tbody tr:nth-child(even) { background-color: #fff; }
        table.items tbody td {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding: 8px 12px;
            border-bottom: 1px solid #f2f3f5;
            font-size: 12px;
        }
        table.items tbody td:last-child { border-bottom: none; }
        table.items tbody td::before {
            content: attr(data-label);
            color: #6b7280;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding-right: 10px;
            white-space: nowrap;
        }
        /* Première ligne = Produit (affiché en bloc, sans label) */
        table.items tbody td:first-child {
            display: block;
            padding: 10px 12px;
            background: #f8f9fb;
            border-bottom: 1px solid #eef0f2;
        }
        table.items tbody td:first-child::before { content: ""; display: none; }

        .totals-block { float: none; width: 100%; margin-top: 8px; }
        .totals-row { font-size: 12px; padding: 6px 0; }
        .totals-row.grand { font-size: 14px; }

        .footer { margin-top: 22px; }
    }
</style>
</head>
<body>

{{-- ── En-tête ──────────────────────────────────────── --}}
<div class="header">
    <div class="header-left">
        <div class="shop-name">{{ $user->shop_name ?: config('app.name') }}</div>
        <div class="shop-info">
            @if($user->phone){{ $user->phone }}<br>@endif
            @if($user->address){{ $user->address }}<br>@endif
            {{ $user->email }}
        </div>
    </div>
    <div class="header-right">
        <div class="invoice-label">FACTURE</div>
        <div class="invoice-number">N° {{ $sale->invoice_number }}</div>
        <div class="invoice-date">{{ $sale->created_at->format('d/m/Y \à H:i') }}</div>
        <div style="margin-top:8px;">
            @php
                $badge = match($sale->payment_status) {
                    'paid'    => ['class' => 'badge-paid',    'label' => 'PAYÉ'],
                    'partial' => ['class' => 'badge-partial', 'label' => 'PARTIEL'],
                    default   => ['class' => 'badge-pending', 'label' => 'EN ATTENTE'],
                };
            @endphp
            <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
        </div>
    </div>
    <div class="clearfix"></div>
</div>

<hr class="divider">

{{-- ── Tableau des articles ────────────────────────── --}}
<table class="items">
    <thead>
        <tr>
            <th style="width:45%">Produit</th>
            <th class="right" style="width:10%">Qté</th>
            <th style="width:15%">Unité</th>
            <th class="right" style="width:15%">Prix unitaire</th>
            <th class="right" style="width:15%">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sale->saleItems as $item)
        <tr>
            <td data-label="Produit">
                {{ $item->product?->name ?? 'Produit supprimé' }}
                @if($item->product?->sku)
                <br><span style="font-size:9px;color:#999">{{ $item->product->sku }}</span>
                @endif
            </td>
            <td class="right" data-label="Qté">{{ $item->quantity }}</td>
            <td data-label="Unité">{{ $item->product?->unit ?? '—' }}</td>
            <td class="right" data-label="Prix">{{ number_format((float)$item->unit_price, 0, ',', ' ') }}</td>
            <td class="right" data-label="Total">{{ number_format((float)$item->subtotal, 0, ',', ' ') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- ── Totaux ─────────────────────────────────────── --}}
<div class="totals-block">
    <div class="totals-row">
        <span>Sous-total</span>
        <span>{{ number_format((float)$sale->total_amount, 0, ',', ' ') }} FCFA</span>
    </div>
    <div class="totals-row grand">
        <span>TOTAL TTC</span>
        <span>{{ number_format((float)$sale->total_amount, 0, ',', ' ') }} FCFA</span>
    </div>
</div>

<div style="clear:both"></div>

<div class="payment-info" style="margin-top:12px;">
    @php
        $methods = [
            'cash' => 'Espèces',
            'mobile_money' => 'Mobile Money',
            'card' => 'Carte bancaire',
            'credit' => 'Crédit',
        ];
    @endphp
    <strong>Mode de paiement :</strong> {{ $methods[$sale->payment_method] ?? $sale->payment_method }}<br>
    <strong>Montant reçu :</strong> {{ number_format((float)$sale->paid_amount, 0, ',', ' ') }} FCFA
    @if($sale->payment_status === 'partial' || $sale->payment_status === 'pending')
    <br><strong>Reste dû :</strong>
    <span style="color:#991b1b; font-weight:bold;">
        {{ number_format((float)$sale->total_amount - (float)$sale->paid_amount, 0, ',', ' ') }} FCFA
    </span>
    @endif
</div>

<hr class="divider-light" style="margin-top:20px;">

{{-- ── Pied de page ────────────────────────────────── --}}
<div class="footer">
    <div class="footer-brand">Merci pour votre confiance — CommerceElite</div>
    <div style="margin-top:4px;">Imprimé le {{ now()->format('d/m/Y \à H:i') }}</div>
    <div style="margin-top:2px;font-size:9px;color:#aaa;">Document généré automatiquement — CommerceElite v1.0</div>
</div>

</body>
</html>
