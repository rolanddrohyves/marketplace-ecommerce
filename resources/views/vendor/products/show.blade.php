@extends('layouts.app')

@section('title', 'Détails du produit - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Catalogue</span>
            <h1 class="page-title">{{ $product->name }}</h1>
            <p class="page-subtitle">Détails du produit et performances.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('vendor.products.edit', $product) }}" class="btn-brand">
                <i class="fas fa-edit"></i>
                Modifier
            </a>
            <a href="{{ route('vendor.products.index') }}" class="btn-secondary">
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

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="space-y-6">
            <div class="form-card p-0 overflow-hidden">
                <div class="grid gap-6 p-6 md:grid-cols-[320px_1fr]">
                    <div class="rounded-2xl bg-slate-100 p-3">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full min-h-[260px] w-full rounded-2xl object-cover">
                        @else
                            <div class="flex h-full min-h-[260px] items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white text-slate-500">
                                <div class="text-center">
                                    <i class="fas fa-image text-3xl mb-3"></i>
                                    <p class="text-sm">Aucune image</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div>
                        <div class="mb-4 flex flex-wrap items-center gap-2">
                            <span class="status-pill">{{ $product->is_active ? 'Actif' : 'Inactif' }}</span>
                            @if($product->is_featured)
                                <span class="status-pill" style="background: rgba(231,169,75,0.1); color: #a86d18; border-color: rgba(231,169,75,0.2);">En vedette</span>
                            @endif
                        </div>
                        <div class="mb-4 text-sm text-slate-500">{{ $product->sku ?? 'SKU non défini' }}</div>
                        <div class="mb-5 text-3xl font-black tracking-tight text-slate-900">{{ number_format($product->price, 0, ',', ' ') }} CFA</div>
                        <p class="text-base leading-7 text-slate-600">{{ $product->description ?? 'Aucune description disponible pour ce produit.' }}</p>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <h3 class="mb-4 text-lg font-bold text-slate-900">Informations générales</h3>
                @php
                    $lastPurchaseDate = $product->orderItems()
                        ->join('orders', 'orders.id', '=', 'order_items.order_id')
                        ->select('orders.ordered_at as ordered_at')
                        ->orderByDesc('orders.ordered_at')
                        ->value('orders.ordered_at');
                @endphp
                <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Catégorie</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->category->name ?? 'Non catégorisé' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Stock</dt>
                        <dd class="mt-2 text-sm font-semibold {{ $product->stock > 10 ? 'text-emerald-600' : ($product->stock > 0 ? 'text-amber-600' : 'text-red-600') }}">{{ $product->stock }} unités</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Prix barré</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->compare_price ? number_format($product->compare_price, 0, ',', ' ') . ' CFA' : 'Non défini' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Stock minimum</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->min_stock ?? 0 }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Date de mise en vente</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $product->created_at ? $product->created_at->format('d/m/Y H:i') : '—' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Dernier achat</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $lastPurchaseDate ? \Carbon\Carbon::parse($lastPurchaseDate)->format('d/m/Y H:i') : 'Aucun achat' }}</dd>
                    </div>
                        @if($product->weight || $product->length || $product->width || $product->height)
                            <div class="md:col-span-2 rounded-2xl bg-slate-50 p-4">
                                <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Dimensions / Poids</dt>
                                <dd class="mt-2 text-sm text-slate-700">
                                    @if($product->weight) Poids: {{ $product->weight }} kg @endif
                                    @if($product->length && $product->width && $product->height)
                                        @if($product->weight) • @endif
                                        Dimensions: {{ $product->length }} × {{ $product->width }} × {{ $product->height }} cm
                                    @endif
                                </dd>
                            </div>
                        @endif
                    @endif
                </dl>
            </div>
        </div>

        <div class="space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div class="metric-card">
                    <div class="metric-label">Vues</div>
                    <div class="metric-value">{{ $product->views ?? 0 }}</div>
                    <div class="metric-meta">Visites du produit</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Vendus</div>
                    <div class="metric-value">{{ $product->sales_count ?? 0 }}</div>
                    <div class="metric-meta">Unités sorties</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Note</div>
                    <div class="metric-value">{{ number_format($product->rating ?? 0, 1) }}</div>
                    <div class="metric-meta">Sur 5</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Avis</div>
                    <div class="metric-value">{{ $product->rating_count ?? 0 }}</div>
                    <div class="metric-meta">Commentaires</div>
                </div>
            </div>

            <div class="form-card">
                <h3 class="mb-4 text-lg font-bold text-slate-900">Actions rapides</h3>
                <div class="space-y-3">
                    <a href="{{ route('vendor.products.edit', $product) }}" class="btn-brand w-full">
                        <i class="fas fa-edit"></i>
                        Modifier le produit
                    </a>
                    <form action="{{ route('vendor.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full rounded-2xl bg-red-600 px-4 py-3 font-semibold text-white transition hover:bg-red-700">
                            <i class="fas fa-trash mr-2"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
