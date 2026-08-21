@extends('layouts.app')

@section('title', 'Rapport des produits - ' . config('app.name'))

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('vendor.reports') }}" class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                    <i class="fas fa-arrow-left"></i>
                    Retour
                </a>
                <h1 class="mt-3 text-2xl font-black tracking-tight text-slate-900">
                    <i class="fas fa-boxes text-red-600 mr-2"></i>
                    Rapport des produits
                </h1>
                <p class="text-sm text-gray-500">Performances de vos produits</p>
            </div>
            <div class="export-panel">
                <div class="export-panel-head">
                    <span class="mini-icon"><i class="fas fa-download"></i></span>
                    <span>Centre d’export</span>
                </div>
                <div class="export-toolbar">
                    <label class="import-btn cursor-pointer">
                        <i class="fas fa-file-import"></i>
                        Importer
                        <input type="file" accept=".csv,.xlsx,.xls,.doc,.pdf" aria-label="Importer un fichier">
                    </label>
                    <a href="{{ route('vendor.reports.products.export', array_merge(request()->query(), ['format' => 'word'])) }}" class="export-btn">Word</a>
                    <a href="{{ route('vendor.reports.products.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="export-btn gold">Excel</a>
                    <a href="{{ route('vendor.reports.products.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="export-btn rose">PDF</a>
                    <button type="button" onclick="window.print()" class="export-btn primary"><i class="fas fa-print"></i> Imprimer</button>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from', $dateFrom->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to', $dateTo->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nom du produit" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-filter mr-1"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if(isset($products) && $products->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Produit</th>
                                <th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Catégorie</th>
                                <th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Prix</th>
                                <th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Stock</th>
                                <th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($products as $product)
                                <tr>
                                    <td class="px-5 py-4 font-medium text-gray-900">{{ $product->name }}</td>
                                    <td class="px-5 py-4 text-sm text-gray-600">{{ $product->category->name ?? 'N/A' }}</td>
                                    <td class="px-5 py-4 text-sm text-gray-600">{{ number_format($product->price, 0) }} CFA</td>
                                    <td class="px-5 py-4 text-sm text-gray-600">{{ $product->stock }}</td>
                                    <td class="px-5 py-4 text-sm text-gray-600">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $product->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-5 py-4">{{ $products->links() }}</div>
            @else
                <div class="p-6 text-center py-12">
                    <i class="fas fa-boxes text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-500">Aucune donnée produit disponible</p>
                    <p class="text-sm text-gray-400 mt-1">Les statistiques apparaîtront une fois que vous aurez des ventes.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection