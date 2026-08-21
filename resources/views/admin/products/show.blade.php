@extends('layouts.app')

@section('title', 'Détails du produit - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Catalogue</span>
            <h1 class="page-title">{{ $product->name }}</h1>
            <p class="page-subtitle">Fiche produit • vue détaillée du catalogue marketplace.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn-brand"><i class="fas fa-edit"></i> Modifier</a>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </div>

    @php
        $stockValue = (int) ($product->stock ?? 0);
        $stockTone = $stockValue > 10 ? 'text-emerald-700' : ($stockValue > 0 ? 'text-amber-700' : 'text-rose-700');
    @endphp

    <div class="kpi-strip mb-6">
        <div class="metric-card">
            <div class="metric-label">Prix</div>
            <div class="metric-value text-slate-900">{{ number_format((float) ($product->price ?? 0), 0, ',', ' ') }} CFA</div>
            <div class="metric-meta">Prix de vente</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Stock</div>
            <div class="metric-value {{ $stockTone }}">{{ $stockValue }}</div>
            <div class="metric-meta">Unité(s) disponible(s)</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Catégorie</div>
            <div class="metric-value text-violet-700 text-xl">{{ $product->category->name ?? 'N/A' }}</div>
            <div class="metric-meta">Classification</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Statut</div>
            <div class="metric-value text-emerald-700 text-xl">{{ ($product->is_active ?? false) ? 'Actif' : 'Inactif' }}</div>
            <div class="metric-meta">Disponibilité</div>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.3fr_0.7fr]">
        <div class="space-y-6">
            <div class="form-card">
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-black text-slate-900"><i class="fas fa-info-circle mr-2 text-[var(--brand)]"></i>Informations générales</h3>
                    <span class="status-pill {{ ($product->is_active ?? false) ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        {{ ($product->is_active ?? false) ? 'Actif' : 'Inactif' }}
                    </span>
                </div>

                @php
                    $lastPurchaseDate = $product->orderItems()
                        ->join('orders', 'orders.id', '=', 'order_items.order_id')
                        ->select('orders.ordered_at as ordered_at')
                        ->orderByDesc('orders.ordered_at')
                        ->value('orders.ordered_at');
                @endphp
                <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">Nom</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->name }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">SKU</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->sku ?? 'Non défini' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">Prix barré</dt>
                        <dd class="mt-2 text-sm text-slate-700">{{ !empty($product->compare_price) ? number_format((float) $product->compare_price, 0, ',', ' ') . ' CFA' : 'Non défini' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">Stock minimum</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->min_stock ?? 0 }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">Catégorie</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->category->name ?? 'Non catégorisé' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">Vendeur</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->vendor->name ?? 'N/A' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">En vedette</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ ($product->is_featured ?? false) ? 'Oui' : 'Non' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">Création</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->created_at ? $product->created_at->format('d/m/Y') : '—' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">Date de mise en vente</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->created_at ? $product->created_at->format('d/m/Y H:i') : '—' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">Dernier achat</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $lastPurchaseDate ? \Carbon\Carbon::parse($lastPurchaseDate)->format('d/m/Y H:i') : 'Aucun achat' }}</dd>
                    </div>
                    <div class="md:col-span-2 rounded-2xl bg-slate-50 p-4">
                        <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">Description</dt>
                        <dd class="mt-2 text-sm leading-6 text-slate-700">{{ $product->description ?? 'Aucune description' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="form-card">
                <h3 class="mb-5 text-lg font-black text-slate-900"><i class="fas fa-chart-bar mr-2 text-emerald-600"></i>Métriques</h3>
                <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
                        <p class="text-2xl font-black text-sky-700">{{ $product->views ?? 0 }}</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Vues</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
                        <p class="text-2xl font-black text-emerald-700">{{ $product->sales_count ?? 0 }}</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Vendus</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
                        <p class="text-2xl font-black text-amber-700">{{ number_format((float) ($product->rating ?? 0), 1) }}</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Note</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
                        <p class="text-2xl font-black text-violet-700">{{ $product->rating_count ?? 0 }}</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Avis</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="form-card">
                <h3 class="mb-4 text-lg font-black text-slate-900"><i class="fas fa-image mr-2 text-sky-600"></i>Image</h3>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full rounded-2xl border border-slate-200 object-cover shadow-sm">
                @else
                    <div class="flex h-64 w-full items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-100 text-slate-400">
                        <i class="fas fa-image text-4xl"></i>
                    </div>
                @endif
            </div>

            <div class="form-card">
                <h3 class="mb-4 text-lg font-black text-slate-900"><i class="fas fa-cog mr-2 text-[var(--brand)]"></i>Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-brand w-full justify-center"><i class="fas fa-edit"></i> Modifier le produit</a>

                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700">
                            <i class="fas fa-trash"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection