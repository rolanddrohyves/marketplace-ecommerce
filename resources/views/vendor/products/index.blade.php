@extends('layouts.app')

@section('title', 'Gestion des produits - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="page-header">
        <div>
            <p class="section-kicker">Catalogue</p>
            <h1 class="page-title">Gestion des produits</h1>
            <p class="page-subtitle">Gérez votre catalogue, le stock et la visibilité de vos articles.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('vendor.products.create') }}" class="btn-brand px-4 py-2.5 text-sm">
                <i class="fas fa-plus"></i>
                Nouveau produit
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="surface mb-6 border-l-4 border-l-emerald-500 bg-emerald-50/80 px-4 py-3 text-sm text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="surface mb-6 border-l-4 border-l-red-500 bg-red-50/80 px-4 py-3 text-sm text-red-700">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <section class="mb-6 grid gap-4 md:grid-cols-4">
        <div class="metric-card">
            <p class="metric-label">Total</p>
            <p class="metric-value text-[var(--brand)]">{{ $products->total() ?? 0 }}</p>
            <p class="metric-meta">Produits référencés</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Actifs</p>
            <p class="metric-value text-emerald-700">{{ $products->where('is_active', true)->count() }}</p>
            <p class="metric-meta">Catalogues visibles</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Stock faible</p>
            <p class="metric-value text-amber-700">{{ $products->filter(fn($product) => $product->stock > 0 && $product->stock <= 10)->count() }}</p>
            <p class="metric-meta">À réapprovisionner</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Ruptures</p>
            <p class="metric-value text-red-700">{{ $products->filter(fn($product) => $product->stock === 0)->count() }}</p>
            <p class="metric-meta">Produits indisponibles</p>
        </div>
    </section>

    <div class="form-card mb-6">
        <form method="GET" action="{{ route('vendor.products.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div>
                <label for="search" class="mb-1 block text-sm font-medium text-slate-700">Rechercher</label>
                <input type="text" name="search" id="search" placeholder="Nom, SKU..." value="{{ request('search') }}" class="w-full">
            </div>
            <div>
                <label for="category_id" class="mb-1 block text-sm font-medium text-slate-700">Catégorie</label>
                <select name="category_id" id="category_id" class="w-full">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                           {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Statut</label>
                <select name="status" id="status" class="w-full">
                    <option value="">Tous</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-brand flex-1 px-4 py-2.5 text-sm">
                    <i class="fas fa-search"></i>
                    Filtrer
                </button>
                <a href="{{ route('vendor.products.index') }}" class="btn-outline px-4 py-2.5 text-sm">
                    <i class="fas fa-undo"></i>
                </a>
            </div>
        </form>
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
            <a href="{{ route('vendor.products.export', array_merge(request()->query(), ['format' => 'word'])) }}" class="export-btn"><i class="fas fa-file-word"></i> Word</a>
            <a href="{{ route('vendor.products.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="export-btn gold"><i class="fas fa-file-excel"></i> Excel</a>
            <a href="{{ route('vendor.products.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="export-btn rose"><i class="fas fa-file-pdf"></i> PDF</a>
            <button type="button" onclick="window.print()" class="export-btn primary"><i class="fas fa-print"></i> Imprimer</button>
        </div>
    </div>

    <div class="table-shell overflow-hidden">
        @if($products->count() > 0)
            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                           <th>Produit</th>
                           <th>Catégorie</th>
                           <th>Prix</th>
                           <th>Stock</th>
                           <th>Mise en vente</th>
                           <th>Dernier achat</th>
                           <th>Statut</th>
                           <th class="text-right">Actions</th>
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
                                           <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-xl object-cover">
                                       @else
                                           <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                                               <i class="fas fa-box"></i>
                                           </div>
                                       @endif
                                       <div>
                                           <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                                           <p class="text-xs text-slate-500">{{ $product->sku ?? 'Pas de SKU' }}</p>
                                       </div>
                                   </div>
                               </td>
                               <td class="text-sm text-slate-600">
                                   {{ $product->category->name ?? 'Non catégorisé' }}
                               </td>
                               <td>
                                   <div class="text-sm font-bold text-slate-900">
                                       {{ number_format($product->price, 0) }} CFA
                                   </div>
                                   @if($product->compare_price)
                                       <div class="text-xs text-slate-400 line-through">
                                           {{ number_format($product->compare_price, 0) }} CFA
                                       </div>
                                   @endif
                               </td>
                               <td>
                                   <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold
                                       @if($product->stock > 10) bg-emerald-50 text-emerald-700
                                       @elseif($product->stock > 0) bg-amber-50 text-amber-700
                                       @else bg-red-50 text-red-700 @endif">
                                       <i class="fas fa-circle text-[8px]"></i>
                                       {{ $product->stock }}
                                   </span>
                               </td>
                               <td class="text-sm text-slate-600">
                                   {{ $product->created_at ? $product->created_at->format('d/m/Y') : '—' }}
                               </td>
                               <td class="text-sm text-slate-600">
                                   {{ $lastPurchaseDate ? \Carbon\Carbon::parse($lastPurchaseDate)->format('d/m/Y') : '—' }}
                               </td>
                               <td>
                                   <span class="status-pill {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                                       {{ $product->is_active ? 'Actif' : 'Inactif' }}
                                   </span>
                               </td>
                               <td class="text-right">
                                   <div class="flex items-center justify-end gap-2">
                                       <a href="{{ route('vendor.products.show', $product) }}" class="rounded-lg border border-sky-200 bg-sky-50 px-2.5 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100" title="Voir">
                                           <i class="fas fa-eye"></i>
                                       </a>
                                       <a href="{{ route('vendor.products.edit', $product) }}" class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-100" title="Modifier">
                                           <i class="fas fa-edit"></i>
                                       </a>
                                       <form action="{{ route('vendor.products.toggle-status', $product) }}" method="POST" class="inline-block">
                                           @csrf
                                           <button type="submit" class="rounded-lg border {{ $product->is_active ? 'border-red-200 bg-red-50 text-red-700 hover:bg-red-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }} px-2.5 py-1.5 text-xs font-semibold" title="{{ $product->is_active ? 'Désactiver' : 'Activer' }}">
                                               <i class="fas {{ $product->is_active ? 'fa-times-circle' : 'fa-check-circle' }}"></i>
                                           </button>
                                       </form>
                                       <form action="{{ route('vendor.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                                           @csrf
                                           @method('DELETE')
                                           <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100" title="Supprimer">
                                               <i class="fas fa-trash"></i>
                                           </button>
                                       </form>
                                   </div>
                               </td>
                           </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-box-open text-4xl text-slate-300"></i>
                <p class="mt-4 text-lg font-semibold text-slate-700">Aucun produit trouvé</p>
                <p class="mt-2 text-sm text-slate-500">Commencez par ajouter votre premier article à votre boutique.</p>
                <a href="{{ route('vendor.products.create') }}" class="btn-brand mt-5 px-4 py-2.5 text-sm">
                    <i class="fas fa-plus"></i>
                    Ajouter un produit
                </a>
            </div>
        @endif
    </div>
</div>
@endsection