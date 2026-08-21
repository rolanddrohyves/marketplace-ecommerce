@extends('layouts.app')

@section('title', 'Commande #' . $order->order_number . ' - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Commandes</span>
            <h1 class="page-title">Commande #{{ $order->order_number }}</h1>
            <p class="page-subtitle">Suivi, détail et préparation.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('vendor.orders.edit', $order) }}" class="btn-brand">
                <i class="fas fa-edit"></i>
                Modifier
            </a>
            <a href="{{ route('vendor.orders.invoice', $order) }}" target="_blank" class="btn-secondary">
                <i class="fas fa-file-invoice"></i>
                Facture
            </a>
            <a href="{{ route('vendor.orders.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1.3fr_0.7fr]">
        <div class="space-y-6">
            <div class="form-card">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
                    <h3 class="text-lg font-bold text-slate-900">Statut de la commande</h3>
                    <span class="status-pill">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <form action="{{ route('vendor.orders.update-status', $order) }}" method="POST" class="flex flex-wrap items-center gap-3">
                    @csrf
                    @method('PUT')
                    <select name="status" onchange="this.form.submit()" class="min-w-[220px]">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>En traitement</option>
                        <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>En préparation</option>
                        <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Prête</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Livrée</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                    </select>
                    @if(!in_array($order->status, ['delivered', 'cancelled']))
                        <button type="submit" class="btn-secondary" formaction="{{ route('vendor.orders.update-status', $order) }}" onclick="this.form.status.value='delivered'; this.form.submit(); return false;">
                            <i class="fas fa-check-circle"></i> Valider la livraison
                        </button>
                    @endif
                </form>
            </div>

            <div class="table-shell">
                <div class="px-5 py-4 border-b border-slate-200">
                    <h3 class="text-lg font-bold text-slate-900">Produits commandés</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="font-semibold text-slate-900">{{ $item->product_name }}</div>
                                    <div class="text-xs text-slate-500">SKU: {{ $item->product_sku ?? 'N/A' }}</div>
                                </td>
                                <td class="text-slate-600">{{ number_format($item->unit_price, 0, ',', ' ') }} CFA</td>
                                <td class="text-slate-600">{{ $item->quantity }}</td>
                                <td class="font-semibold text-slate-900">{{ number_format($item->total, 0, ',', ' ') }} CFA</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div class="form-card">
                <h3 class="mb-4 text-lg font-bold text-slate-900">Client</h3>
                <div class="space-y-2 text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">{{ $order->customer_name ?? 'Client inconnu' }}</p>
                    <p>{{ $order->customer_email ?? '—' }}</p>
                    <p>{{ $order->customer_phone ?? '—' }}</p>
                </div>
            </div>

            <div class="form-card">
                <h3 class="mb-4 text-lg font-bold text-slate-900">Livraison</h3>
                <dl class="space-y-3 text-sm text-slate-600">
                    <div class="flex items-center justify-between gap-3">
                        <dt>Adresse</dt>
                        <dd class="text-right text-slate-900">{{ $order->shipping_address ?? 'Non renseignée' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt>Ville</dt>
                        <dd class="text-right text-slate-900">{{ $order->shipping_city ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt>Transport</dt>
                        <dd class="text-right text-slate-900">{{ $order->shipping_method ?? 'Standard' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt>Numéro suivi</dt>
                        <dd class="text-right text-slate-900">{{ $order->tracking_number ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="form-card">
                <h3 class="mb-4 text-lg font-bold text-slate-900">Résumé</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-600">Sous-total</dt>
                        <dd class="font-semibold text-slate-900">{{ number_format($order->subtotal ?? 0, 0, ',', ' ') }} CFA</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-600">Livraison</dt>
                        <dd class="font-semibold text-slate-900">{{ number_format($order->shipping_fee ?? 0, 0, ',', ' ') }} CFA</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-600">Total</dt>
                        <dd class="text-lg font-black text-slate-900">{{ number_format($order->total ?? 0, 0, ',', ' ') }} CFA</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
