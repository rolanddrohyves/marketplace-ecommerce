@extends('layouts.app')

@section('title', 'Détails de la commande - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Operations</span>
            <h1 class="page-title">Commande #{{ $order->order_number }}</h1>
            <p class="page-subtitle">Détails complets de la commande et du client.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.orders.index') }}" class="btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1.3fr_0.7fr]">
        <div class="space-y-6">
            <div class="form-card">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <h3 class="text-lg font-black text-slate-900">Statut de la commande</h3>
                    <span class="status-pill {{ $order->status == 'pending' ? 'bg-amber-100 text-amber-700' : ($order->status == 'processing' ? 'bg-sky-100 text-sky-700' : ($order->status == 'delivered' ? 'bg-emerald-100 text-emerald-700' : ($order->status == 'cancelled' ? 'bg-rose-100 text-rose-700' : 'bg-violet-100 text-violet-700'))) }}">{{ ucfirst($order->status) }}</span>
                </div>
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex flex-wrap items-center gap-3">
                    @csrf
                    @method('PUT')
                    <select name="status" onchange="this.form.submit()" class="min-w-[220px]">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>En traitement</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Livrée</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </form>
            </div>

            <div class="table-shell">
                <div class="border-b border-slate-200 px-5 py-4"><h3 class="text-lg font-black text-slate-900">Produits commandés</h3></div>
                <table>
                    <thead>
                        <tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Total</th></tr>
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
                                <td class="font-semibold text-slate-900">{{ number_format($item->total_price ?? $item->total, 0, ',', ' ') }} CFA</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="px-4 py-3 text-right font-semibold text-slate-700">Sous-total</td><td class="px-4 py-3 font-bold text-slate-900">{{ number_format($order->subtotal, 0, ',', ' ') }} CFA</td></tr>
                        @if($order->discount > 0)
                            <tr><td colspan="3" class="px-4 py-3 text-right font-semibold text-slate-700">Remise</td><td class="px-4 py-3 text-rose-600">-{{ number_format($order->discount, 0, ',', ' ') }} CFA</td></tr>
                        @endif
                        <tr><td colspan="3" class="px-4 py-3 text-right font-semibold text-slate-700">Livraison</td><td class="px-4 py-3 text-slate-900">{{ number_format($order->shipping_fee, 0, ',', ' ') }} CFA</td></tr>
                        <tr><td colspan="3" class="px-4 py-3 text-right font-black text-slate-900">Total</td><td class="px-4 py-3 text-lg font-black text-emerald-700">{{ number_format($order->total, 0, ',', ' ') }} CFA</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div class="form-card">
                <h3 class="mb-4 text-lg font-black text-slate-900">Client</h3>
                <div class="space-y-2 text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">{{ $order->customer->full_name ?? $order->customer_name ?? 'Client inconnu' }}</p>
                    <p>{{ $order->customer->email ?? 'Email non fourni' }}</p>
                    <p>{{ $order->customer->phone ?? 'Téléphone non fourni' }}</p>
                </div>
            </div>
            <div class="form-card">
                <h3 class="mb-4 text-lg font-black text-slate-900">Livraison</h3>
                <dl class="space-y-3 text-sm text-slate-600">
                    <div class="flex justify-between gap-3"><dt>Adresse</dt><dd class="text-right text-slate-900">{{ $order->shipping_address ?? 'Non renseignée' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>Ville</dt><dd class="text-right text-slate-900">{{ $order->shipping_city ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>Mode</dt><dd class="text-right text-slate-900">{{ $order->shipping_method ?? 'Standard' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt>Tracking</dt><dd class="text-right text-slate-900">{{ $order->tracking_number ?? '—' }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
