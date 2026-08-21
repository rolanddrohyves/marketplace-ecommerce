@extends('layouts.app')

@section('title', 'Commande #' . $order->order_number . ' - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="section-kicker">Commande</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">#{{ $order->order_number }}</h1>
            <p class="mt-2 text-slate-500">Détails, articles et suivi du paiement.</p>
        </div>
        <a href="{{ route('customer.orders') }}" class="btn-brand px-4 py-2.5 text-sm">
            <i class="fas fa-arrow-left"></i> Retour aux commandes
        </a>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="space-y-6">
            <div class="form-card">
                <h2 class="mb-4 text-xl font-bold text-slate-900">Articles commandés</h2>

                <div class="space-y-4">
                    @foreach($order->items as $item)
                        @php $product = $item->product; @endphp
                        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-4">
                                <div class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-xl bg-white ring-1 ring-slate-200">
                                    @if($product && $product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                    @else
                                        <i class="fas fa-box text-slate-300"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">{{ $product->name ?? 'Produit' }}</p>
                                    <p class="text-sm text-slate-500">Quantité : {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <div class="text-left sm:text-right">
                                <p class="font-bold text-slate-900">{{ number_format($item->price * $item->quantity, 0) }} CFA</p>
                                <p class="text-xs text-slate-500">{{ number_format($item->price, 0) }} CFA / unité</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="form-card">
                <h2 class="mb-4 text-xl font-bold text-slate-900">Résumé</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Vendeur</dt>
                        <dd class="font-semibold text-slate-900">{{ $order->vendor->name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Date</dt>
                        <dd class="font-semibold text-slate-900">{{ $order->ordered_at ? $order->ordered_at->format('d/m/Y H:i') : '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Méthode de paiement</dt>
                        <dd class="font-semibold text-slate-900">{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'N/A')) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Statut</dt>
                        <dd>
                            <span class="status-pill">{{ ucfirst($order->status) }}</span>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="form-card">
                <h2 class="mb-4 text-xl font-bold text-slate-900">Montant</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Sous-total</span>
                        <span class="font-semibold text-slate-900">{{ number_format($order->subtotal, 0) }} CFA</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Livraison</span>
                        <span class="font-semibold text-slate-900">{{ number_format($order->shipping_fee, 0) }} CFA</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Taxe</span>
                        <span class="font-semibold text-slate-900">{{ number_format($order->tax, 0) }} CFA</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-200 pt-3">
                        <span class="text-base font-bold text-slate-900">Total</span>
                        <span class="text-lg font-black text-[var(--brand)]">{{ number_format($order->total, 0) }} CFA</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
