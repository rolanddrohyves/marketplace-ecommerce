<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Facture #{{ $order->order_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 28px; }
        .header p { margin: 5px 0; color: #666; }
        .info { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .info-box { flex: 1; }
        .info-box h3 { margin: 0 0 10px 0; font-size: 14px; color: #666; }
        .info-box p { margin: 3px 0; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background: #f5f5f5; padding: 10px; text-align: left; font-size: 12px; text-transform: uppercase; color: #666; }
        td { padding: 10px; border-bottom: 1px solid #eee; font-size: 14px; }
        .total { margin-top: 20px; text-align: right; }
        .total table { width: 300px; margin-left: auto; }
        .total td { border: none; padding: 5px 10px; }
        .total .grand-total { font-size: 18px; font-weight: bold; color: #2563eb; }
        .footer { text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; color: #999; font-size: 12px; }
        .status { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-processing { background: #dbeafe; color: #1e40af; }
        .status-delivered { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <p>Facture #{{ $order->order_number }}</p>
        <p>Date: {{ $order->ordered_at ? $order->ordered_at->format('d/m/Y') : $order->created_at->format('d/m/Y') }}</p>
        <span class="status status-{{ $order->status }}">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    <div class="info">
        <div class="info-box">
            <h3>Vendeur</h3>
            <p><strong>{{ $order->vendor->name ?? 'N/A' }}</strong></p>
            <p>{{ $order->vendor->address ?? '' }}</p>
            <p>{{ $order->vendor->phone ?? '' }}</p>
            <p>{{ $order->vendor->email ?? '' }}</p>
        </div>
        <div class="info-box">
            <h3>Client</h3>
            <p><strong>{{ $order->customer->full_name ?? 'Client inconnu' }}</strong></p>
            <p>{{ $order->customer->address ?? '' }}</p>
            <p>{{ $order->customer->phone ?? '' }}</p>
            <p>{{ $order->customer->email ?? '' }}</p>
        </div>
        <div class="info-box">
            <h3>Informations</h3>
            <p><strong>Méthode de paiement:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'Non spécifié')) }}</p>
            <p><strong>Statut paiement:</strong> {{ ucfirst($order->payment_status ?? 'Non spécifié') }}</p>
            @if($order->tracking_number)
                <p><strong>Suivi:</strong> {{ $order->tracking_number }}</p>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>SKU</th>
                <th style="text-align:right">Prix unitaire</th>
                <th style="text-align:center">Quantité</th>
                <th style="text-align:right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->product_sku ?? 'N/A' }}</td>
                    <td style="text-align:right">{{ number_format($item->unit_price, 0) }} CFA</td>
                    <td style="text-align:center">{{ $item->quantity }}</td>
                    <td style="text-align:right">{{ number_format($item->total_price, 0) }} CFA</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <table>
            <tr>
                <td>Sous-total</td>
                <td>{{ number_format($order->subtotal, 0) }} CFA</td>
            </tr>
            @if($order->discount > 0)
                <tr>
                    <td>Remise</td>
                    <td style="color:red">-{{ number_format($order->discount, 0) }} CFA</td>
                </tr>
            @endif
            <tr>
                <td>Frais de livraison</td>
                <td>{{ number_format($order->shipping_fee, 0) }} CFA</td>
            </tr>
            <tr>
                <td><strong>Total</strong></td>
                <td class="grand-total">{{ number_format($order->total, 0) }} CFA</td>
            </tr>
        </table>
    </div>

    @if($order->notes)
        <div style="margin-top:30px; padding:15px; background:#f9f9f9; border-radius:5px;">
            <p style="margin:0; font-size:14px; color:#666;"><strong>Notes:</strong> {{ $order->notes }}</p>
        </div>
    @endif

    <div class="footer">
        <p>Merci de votre confiance !</p>
        <p>{{ config('app.name') }} - Tous droits réservés</p>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>