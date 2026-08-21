@extends('layouts.app')

@section('title', 'Rapport des ventes - ' . config('app.name'))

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
                    <i class="fas fa-chart-line text-yellow-600 mr-2"></i>
                    Rapport des ventes
                </h1>
                <p class="text-sm text-gray-500">Analyse détaillée de vos ventes</p>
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
                    <a href="{{ route('vendor.reports.sales.export', array_merge(request()->query(), ['format' => 'word'])) }}" class="export-btn">Word</a>
                    <a href="{{ route('vendor.reports.sales.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="export-btn gold">Excel</a>
                    <a href="{{ route('vendor.reports.sales.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="export-btn rose">PDF</a>
                    <button type="button" onclick="window.print()" class="export-btn primary"><i class="fas fa-print"></i> Imprimer</button>
                </div>
            </div>
        </div>

        {{-- Filtres --}}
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
                <div class="flex items-end">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-filter mr-1"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>

        {{-- Graphique placeholder --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Évolution des ventes</h3>
            <div class="h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                <p class="text-gray-400">Graphique des ventes (à venir)</p>
            </div>
        </div>

        {{-- Tableau des ventes --}}
        <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
            <div class="p-6 text-center py-12">
                <i class="fas fa-chart-line text-gray-300 text-5xl mb-4"></i>
                <p class="text-gray-500">Aucune donnée de vente disponible</p>
            </div>
        </div>
    </div>
</div>
@endsection