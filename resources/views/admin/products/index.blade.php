@extends('layouts.app')

@section('title', 'Gestion des produits - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Catalogue</span>
            <h1 class="page-title">Gestion des produits</h1>
            <p class="page-subtitle">Suivi premium de l’inventaire et des performances marketplace.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @php
        $productCollection = $products instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator
            ? $products->items()
            : ($products ?? collect());

        $activeProductsCount = collect($productCollection)->filter(fn($product) => is_object($product) && ($product->is_active ?? false))->count();
        $outOfStockProductsCount = collect($productCollection)->filter(fn($product) => is_object($product) && (!($product->is_active ?? false) || (($product->stock ?? 0) <= 0)))->count();
        $estimatedRevenue = collect($productCollection)->sum(fn($product) => is_object($product) ? (($product->price ?? 0) * ($product->stock ?? 0)) : 0);
    @endphp

    <div class="kpi-strip mb-6">
        <div class="metric-card"><div class="metric-label">Produits</div><div class="metric-value">{{ $products->total() ?? 0 }}</div><div class="metric-meta">Catalogues actifs</div></div>
        <div class="metric-card"><div class="metric-label">Actifs</div><div class="metric-value text-emerald-700">{{ $activeProductsCount }}</div><div class="metric-meta">Disponibles</div></div>
        <div class="metric-card"><div class="metric-label">Rupture</div><div class="metric-value text-rose-700">{{ $outOfStockProductsCount }}</div><div class="metric-meta">À traiter</div></div>
        <div class="metric-card"><div class="metric-label">CA estimé</div><div class="metric-value text-amber-700">{{ number_format($estimatedRevenue, 0, ',', ' ') }}</div><div class="metric-meta">CFA</div></div>
    </div>

    <div class="export-panel mb-6">
        <div class="export-panel-head">
            <span class="mini-icon"><i class="fas fa-download"></i></span>
            <span>Centre d’export</span>
        </div>
        <div class="export-toolbar">
            <label class="import-btn">
                <i class="fas fa-file-import"></i>
                Importer
                <input type="file" accept=".csv,.xlsx,.xls,.doc,.pdf" aria-label="Importer un fichier">
            </label>
            <a href="{{ route('admin.products.export', array_merge(request()->query(), ['format' => 'word'])) }}" class="export-btn"><i class="fas fa-file-word"></i> Word</a>
            <a href="{{ route('admin.products.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="export-btn gold"><i class="fas fa-file-excel"></i> Excel</a>
            <a href="{{ route('admin.products.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="export-btn rose"><i class="fas fa-file-pdf"></i> PDF</a>
            <button type="button" onclick="window.print()" class="export-btn primary"><i class="fas fa-print"></i> Imprimer</button>
        </div>
    </div>

    <div class="table-shell">
        @if(isset($products) && $products->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Vendeur</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Mise en vente</th>
                        <th>Dernier achat</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        @php
                            $lastPurchaseDate = $product->orderItems()
                                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                                ->select('orders.ordered_at as ordered_at')
                                ->orderByDesc('orders.ordered_at')
                                ->value('orders.ordered_at');
                        @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-10 w-10 rounded-xl object-cover">
                                    @else
                                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-500"><i class="fas fa-box"></i></div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $product->name }}</div>
                                        <div class="text-xs text-slate-500">SKU: {{ $product->sku ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-slate-600">{{ $product->vendor->name ?? 'N/A' }}</td>
                            <td class="text-slate-600">{{ $product->category->name ?? 'N/A' }}</td>
                            <td class="font-semibold text-slate-900">{{ number_format($product->price, 0, ',', ' ') }} CFA</td>
                            <td class="font-medium {{ ($product->stock ?? 0) > 10 ? 'text-emerald-600' : (($product->stock ?? 0) > 0 ? 'text-amber-600' : 'text-rose-600') }}">{{ $product->stock ?? 0 }}</td>
                            <td class="text-sm text-slate-600">{{ $product->created_at ? $product->created_at->format('d/m/Y') : '—' }}</td>
                            <td class="text-sm text-slate-600">{{ $lastPurchaseDate ? \Carbon\Carbon::parse($lastPurchaseDate)->format('d/m/Y') : '—' }}</td>
                            <td><span class="status-pill {{ ($product->is_active ?? false) ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ ($product->is_active ?? false) ? 'Actif' : 'Inactif' }}</span></td>
                            <td>
                                <div class="admin-table-actions">
                                    <a href="{{ route('admin.products.show', $product) }}" title="Voir"><i class="fas fa-eye"></i></a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Supprimer"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-slate-200 px-5 py-4">{{ $products->links() }}</div>
        @else
            <div class="empty-state">
                <i class="fas fa-boxes text-4xl mb-4 text-slate-300"></i>
                <p class="text-lg font-semibold text-slate-700">Aucun produit trouvé</p>
            </div>
        @endif
    </div>
</div>
@endsection
