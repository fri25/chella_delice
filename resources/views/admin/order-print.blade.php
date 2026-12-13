@php
    use App\Filament\Resources\Orders\Schemas\OrderInfolist;
    $fcfa = fn ($n) => number_format((int) $n, 0, ',', ' ').' FCFA';
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Bon {{ $order->number }}</title>
    <meta name="robots" content="noindex">
    <style>
        body { font: 14px/1.45 system-ui, sans-serif; color: #111; max-width: 780px; margin: 24px auto; padding: 0 16px; }
        h1 { font-size: 22px; margin: 0; }
        .muted { color: #555; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin: 16px 0; }
        .box { border: 1px solid #ccc; border-radius: 8px; padding: 10px 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { text-align: left; padding: 8px 6px; border-bottom: 1px solid #ddd; vertical-align: top; }
        td.r, th.r { text-align: right; }
        .big { font-size: 18px; font-weight: 700; }
        img { max-width: 220px; max-height: 220px; border-radius: 6px; margin-top: 6px; }
        @media print { .noprint { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <p class="noprint"><button onclick="window.print()">Imprimer</button></p>

    <h1>{{ config('shop.name') }} — Bon de commande {{ $order->number }}</h1>
    <p class="muted">Reçue le {{ $order->created_at->translatedFormat('j F Y à H\hi') }} · Statut : {{ $order->status->label() }}</p>

    <div class="grid">
        <div class="box">
            <strong>Client</strong><br>
            {{ $order->customer_name }}<br>
            {{ $order->customer_phone }}<br>
            @if ($order->customer_area){{ $order->customer_area }}<br>@endif
            @if ($order->notes)<em>« {{ $order->notes }} »</em>@endif
        </div>
        <div class="box">
            <strong>{{ $order->fulfillment->label() }}</strong><br>
            <span class="big">{{ ucfirst($order->scheduled_at->translatedFormat('l j F Y à H\hi')) }}</span><br>
            @if ($order->deliveryZone){{ $order->deliveryZone->name }} — {{ $order->delivery_address }}@endif
        </div>
    </div>

    <table>
        <thead><tr><th>Qté</th><th>Article</th><th>Détails</th><th class="r">Montant</th></tr></thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td class="big">{{ $item->quantity }}</td>
                    <td><strong>{{ $item->product_name }}</strong>@if ($item->variant_label)<br>{{ $item->variant_label }}@endif</td>
                    <td>
                        {!! collect(OrderInfolist::customizationLines($item))->map(fn ($l) => e($l))->implode('<br>') ?: '—' !!}
                        @if ($item->inspiration_photo)
                            <br><img src="{{ Storage::disk('local')->temporaryUrl($item->inspiration_photo, now()->addHour()) }}" alt="Inspiration">
                        @endif
                    </td>
                    <td class="r">{{ $fcfa($item->line_total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table style="width: 50%; margin-left: auto;">
        <tr><td>Sous-total</td><td class="r">{{ $fcfa($order->subtotal) }}</td></tr>
        @if ($order->discount)<tr><td>Réduction</td><td class="r">− {{ $fcfa($order->discount) }}</td></tr>@endif
        @if ($order->delivery_fee)<tr><td>Livraison</td><td class="r">{{ $fcfa($order->delivery_fee) }}</td></tr>@endif
        <tr><td><strong>Total</strong></td><td class="r"><strong>{{ $fcfa($order->total) }}</strong></td></tr>
        <tr><td>Déjà payé</td><td class="r">{{ $fcfa($order->amount_paid) }}</td></tr>
        <tr><td class="big">Reste à encaisser</td><td class="r big">{{ $fcfa($order->balanceDue()) }}</td></tr>
    </table>
</body>
</html>
