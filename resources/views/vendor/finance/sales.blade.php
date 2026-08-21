@extends('layouts.app')

@section('title', 'Ventes - ' . config('app.name'))

@section('content')
<div class="py-8"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('vendor.finance') }}" class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
            <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-900">Historique des ventes</h1>
        </div>
        <div class="export-toolbar">
            <label class="import-btn cursor-pointer">
                <i class="fas fa-file-import"></i>
                Importer
                <input type="file" accept=".csv,.xlsx,.xls,.doc,.pdf" aria-label="Importer un fichier">
            </label>
            <a href="{{ route('vendor.finance.sales.export', array_merge(request()->query(), ['format' => 'word'])) }}" class="export-btn">Word</a>
            <a href="{{ route('vendor.finance.sales.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="export-btn gold">Excel</a>
            <a href="{{ route('vendor.finance.sales.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="export-btn rose">PDF</a>
            <button type="button" onclick="window.print()" class="export-btn primary"><i class="fas fa-print"></i> Imprimer</button>
        </div>
    </div>
    <form method="GET" class="mb-6 grid grid-cols-1 gap-4 rounded-lg bg-white p-4 shadow sm:grid-cols-3"><div><label class="block text-sm font-medium text-gray-700">Du</label><input type="date" name="date_from" value="{{ request('date_from', $dateFrom->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border-gray-300"></div><div><label class="block text-sm font-medium text-gray-700">Au</label><input type="date" name="date_to" value="{{ request('date_to', $dateTo->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border-gray-300"></div><div class="flex items-end"><button class="w-full rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white">Filtrer</button></div></form>
    <div class="overflow-hidden rounded-lg bg-white shadow"><div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-200"><thead class="bg-gray-50"><tr><th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Commande</th><th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Client</th><th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Date</th><th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Statut</th><th class="px-5 py-3 text-right text-xs uppercase text-gray-500">Total</th></tr></thead><tbody class="divide-y divide-gray-100">@forelse($sales as $sale)<tr><td class="px-5 py-4 font-medium text-gray-900">#{{ $sale->order_number }}<p class="text-xs font-normal text-gray-500">{{ $sale->items->count() }} article(s)</p></td><td class="px-5 py-4 text-sm text-gray-600">{{ $sale->customer->full_name ?? 'Client invité' }}</td><td class="px-5 py-4 text-sm text-gray-600">{{ $sale->ordered_at?->format('d/m/Y H:i') }}</td><td class="px-5 py-4 text-sm text-gray-600">{{ ucfirst($sale->status) }}</td><td class="px-5 py-4 text-right font-semibold text-gray-900">{{ number_format($sale->total, 0) }} CFA</td></tr>@empty<tr><td colspan="5" class="px-5 py-12 text-center text-gray-500">Aucune vente sur cette période.</td></tr>@endforelse</tbody></table></div><div class="border-t border-gray-200 px-5 py-4">{{ $sales->links() }}</div></div>
</div></div>
@endsection
