<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 28px 36px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1c2430;
        }

        .head {
            width: 100%;
            margin-bottom: 14px;
        }

        .head td {
            vertical-align: top;
        }

        .logo {
            height: 60px;
            width: 60px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #0b5a9e;
            margin-bottom: 3px;
        }

        .doc-title {
            font-size: 24px;
            font-weight: bold;
            color: #0b5a9e;
            letter-spacing: 2px;
        }

        .doc-ref {
            font-size: 13px;
            font-weight: bold;
            margin: 2px 0 4px;
        }

        .rule {
            border-top: 3px solid #0b5a9e;
            margin: 0 0 18px;
        }

        .muted {
            color: #6b7280;
        }

        .box {
            border: 1px solid #e2e6ec;
            padding: 10px 12px;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        table.items th {
            background: #0b5a9e;
            color: #fff;
            text-align: left;
            padding: 7px;
            font-size: 10px;
        }

        table.items td {
            padding: 7px;
            border-bottom: 1px solid #e2e6ec;
        }

        .r {
            text-align: right;
        }

        table.totals {
            width: 42%;
            margin: 14px 0 0 auto;
            border-collapse: collapse;
        }

        table.totals td {
            padding: 5px 7px;
        }

        table.totals tr.grand td {
            background: #e8f0f8;
            font-weight: bold;
            font-size: 13px;
        }

        .foot {
            margin-top: 28px;
            font-size: 10px;
            color: #6b7280;
        }

        .draft {
            position: fixed;
            top: 38%;
            left: 8%;
            font-size: 90px;
            color: #dc2626;
            opacity: .12;
            transform: rotate(-30deg);
        }

        .sign td {
            width: 50%;
            height: 80px;
            border: 1px solid #e2e6ec;
            padding: 8px;
            vertical-align: top;
        }
    </style>
</head>
<body>

    @if ($draft)
        <div class="draft">BROUILLON</div>
    @endif

    {{-- En-tête --}}
    <table class="head">
        <tr>
            <td style="width:62%">
                <table style="border-collapse:collapse">
                    <tr>
                        @if ($logo)
                            <td style="padding:0 12px 0 0; vertical-align:middle">
                                <img class="logo" src="{{ $logo }}">
                            </td>
                        @endif
                        <td style="padding:0; vertical-align:middle">
                            <div class="company-name">{{ $company['name'] }}</div>
                            <div class="muted" style="line-height:1.5">
                                {{ $company['address'] }}<br>
                                {{ $company['phone'] }} · {{ $company['email'] }}
                                @if ($company['rccm'] || $company['ncc'])
                                    <br>
                                    @if ($company['rccm']) RCCM : {{ $company['rccm'] }} @endif
                                    @if ($company['rccm'] && $company['ncc']) · @endif
                                    @if ($company['ncc']) NCC : {{ $company['ncc'] }} @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="r" style="width:38%">
                <div class="doc-title">DEVIS</div>
                <div class="doc-ref">{{ $q->reference }}</div>
                <div class="muted">Émis le {{ ($q->sent_at ?? now())->format('d/m/Y') }}</div>
                <div class="muted">Valable jusqu'au {{ $q->valid_until?->format('d/m/Y') }}</div>
            </td>
        </tr>
    </table>
    <div class="rule"></div>

    <!-- Informations Client -->
    <div class="box">
        <strong>Client</strong><br>
        {{ $q->client?->display_name }}<br>
        @if ($q->client?->address)
            {{ $q->client->address }}{{ $q->client->city ? ', '.$q->client->city : '' }}<br>
        @endif
        {{ $q->client?->phone }} · {{ $q->client?->email }}
        @if ($q->client?->rccm)
            <br>RCCM : {{ $q->client->rccm }}
        @endif
        @if ($q->client?->ncc)
            · NCC : {{ $q->client->ncc }}
        @endif
    </div>

    <!-- Objet -->
    <p style="margin: 16px 0 0;">
        <strong>Objet :</strong> {{ $q->title }}
        @if ($q->service)
            <span class="muted">({{ $q->service->name }})</span>
        @endif
    </p>

    <!-- Tableau des articles -->
    <table class="items">
        <tr>
            <th>Désignation</th>
            <th class="r">Qté</th>
            <th class="r">Prix unitaire</th>
            <th class="r">Total</th>
        </tr>
        @foreach ($q->items as $i)
        <tr>
            <td>{{ $i->designation }}</td>
            <td class="r">{{ rtrim(rtrim($i->quantity, '0'), '.') }} {{ $i->unit }}</td>
            <td class="r">{{ \App\Models\Quote::money($i->unit_price) }}</td>
            <td class="r">{{ \App\Models\Quote::money($i->total) }}</td>
        </tr>
        @endforeach
    </table>

    <!-- Totaux -->
    <table class="totals">
        <tr>
            <td>Sous-total HT</td>
            <td class="r">{{ \App\Models\Quote::money($q->subtotal) }}</td>
        </tr>
        <tr>
            <td>TVA ({{ rtrim(rtrim($q->tax_rate, '0'), '.') }} %)</td>
            <td class="r">{{ \App\Models\Quote::money($q->tax_amount) }}</td>
        </tr>
        <tr class="grand">
            <td>Total TTC</td>
            <td class="r">{{ \App\Models\Quote::money($q->total) }}</td>
        </tr>
    </table>

    <!-- Notes -->
    @if ($q->notes)
        <p style="margin-top: 16px;">
            <strong>Notes :</strong><br>
            {{ $q->notes }}
        </p>
    @endif

    <!-- Signatures -->
    <table class="sign" style="width: 100%; margin-top: 26px; border-collapse: separate; border-spacing: 8px 0;">
        <tr>
            <td>
                Pour {{ $company['name'] }}<br>
                <span class="muted">Cachet et signature</span>
            </td>
            <td>
                Bon pour accord<br>
                <span class="muted">Date, nom et signature du client</span>
            </td>
        </tr>
    </table>

    <!-- Pied de page -->
    <div class="foot">
        {{ $company['quote_terms'] }}
    </div>
</body>
</html>