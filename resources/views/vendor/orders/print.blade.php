<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Commande #{{ $order->order_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; margin: 0 auto; max-width: 800px; padding: 24px; }
        h1 { margin-bottom: 4px; }
        .muted { color: #6b7280; }
        .columns { display: flex; justify-content: space-between; gap: 32px; margin: 28px 0; }
        .columns > div { flex: 1; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: 10px 0; text-align: left; }
        th:last-child, td:last-child { text-align: right; }
        .totals { margin-left: auto; margin-top: 20px; max-width: 320px; }
        .totals div { display: flex; justify-content: space-between; padding: 5px 0; }
        .total { border-top: 2px solid #111827; font-size: 1.2rem; font-weight: bold; margin-top: 6px; padding-top: 10px; }
        @media print { body { padding: 0; } .no-print { display: none; } }
        @media (max-width: 600px) { body { padding: 16px; } .columns { display: block; } .columns > div { margin-bottom: 18px; } }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()">Imprimer</button>
    <h1>Commande #{{ $order->order_number }}</h1>
    <p class="muted">{{ $order->ordered_at?->format('d/m/Y H:i') ?? $order->created_at->format('d/m/Y H:i') }}</p>

    <div class="columns">
        <div>
            <strong>Vendeur</strong>
            <p>{{ $order->vendor->name ?? 'N/A' }}<br>{{ $order->vendor->address ?? '' }}<br>{{ $order->vendor->phone ?? '' }}</p>
        </div>
        <div>
            <strong>Livraison</strong>
            <p>{{ $order->shipping_address ?? 'Adresse non fournie' }}</p>
        </div>
    </div>

    <table>
        <thead><tr><th>Produit</th><th>Prix</th><th>Qté</th><th>Total</th></tr></thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ number_format($item->unit_price, 0) }} CFA</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->total_price, 0) }} CFA</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div><span>Sous-total</span><span>{{ number_format($order->subtotal, 0) }} CFA</span></div>
        <div><span>TVA</span><span>{{ number_format($order->tax, 0) }} CFA</span></div>
        <div><span>Livraison</span><span>{{ number_format($order->shipping_fee, 0) }} CFA</span></div>
        <div class="total"><span>Total</span><span>{{ number_format($order->total, 0) }} CFA</span></div>
    </div>
</body>
</html>
