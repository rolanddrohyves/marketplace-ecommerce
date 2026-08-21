@extends('layouts.app')

@section('title', 'Gestion des commandes - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Operations</span>
            <h1 class="page-title">Gestion des commandes</h1>
            <p class="page-subtitle">Pilotage centralisé des achats, livraisons et opérations.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if(isset($stats))
        <div class="kpi-strip mb-6">
            <div class="metric-card"><div class="metric-label">Total</div><div class="metric-value">{{ $stats['total'] ?? 0 }}</div><div class="metric-meta">Commandes</div></div>
            <div class="metric-card"><div class="metric-label">En attente</div><div class="metric-value text-amber-700">{{ $stats['pending'] ?? 0 }}</div><div class="metric-meta">Ordres ouverts</div></div>
            <div class="metric-card"><div class="metric-label">En cours</div><div class="metric-value text-sky-700">{{ ($stats['processing'] ?? 0) + ($stats['preparing'] ?? 0) + ($stats['ready'] ?? 0) }}</div><div class="metric-meta">Préparation</div></div>
            <div class="metric-card"><div class="metric-label">Livrées</div><div class="metric-value text-emerald-700">{{ $stats['delivered'] ?? 0 }}</div><div class="metric-meta">Validées</div></div>
        </div>
    @endif

    <div class="form-card mb-6">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div>
                <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">Statut</label>
                <select name="status" id="status" class="w-full">
                    <option value="">Tous</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>En traitement</option>
                    <option value="preparing" {{ request('status') == 'preparing' ? 'selected' : '' }}>En préparation</option>
                    <option value="ready" {{ request('status') == 'ready' ? 'selected' : '' }}>Prête</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livrée</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                </select>
            </div>
            <div>
                <label for="date_from" class="mb-2 block text-sm font-semibold text-slate-700">Date début</label>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="w-full">
            </div>
            <div>
                <label for="date_to" class="mb-2 block text-sm font-semibold text-slate-700">Date fin</label>
                <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="w-full">
            </div>
            <div>
                <label for="search" class="mb-2 block text-sm font-semibold text-slate-700">Recherche</label>
                <div class="flex gap-2">
                    <input type="text" name="search" id="search" placeholder="N° commande..." value="{{ request('search') }}" class="w-full">
                    <button type="submit" class="btn-brand"><i class="fas fa-search"></i></button>
                    <a href="{{ route('admin.orders.index') }}" class="btn-secondary"><i class="fas fa-undo"></i></a>
                </div>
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
            <a href="{{ route('admin.orders.export', array_merge(request()->query(), ['format' => 'word'])) }}" class="export-btn"><i class="fas fa-file-word"></i> Word</a>
            <a href="{{ route('admin.orders.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="export-btn gold"><i class="fas fa-file-excel"></i> Excel</a>
            <a href="{{ route('admin.orders.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="export-btn rose"><i class="fas fa-file-pdf"></i> PDF</a>
            <button type="button" onclick="window.print()" class="export-btn primary"><i class="fas fa-print"></i> Imprimer</button>
        </div>
    </div>

    <div class="table-shell">
        @if(isset($orders) && $orders->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Commande</th>
                        <th>Client</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>
                                <div class="font-semibold text-slate-900">#{{ $order->order_number }}</div>
                                <div class="text-xs text-slate-500">{{ $order->payment_status ?? 'Paiement non renseigné' }}</div>
                            </td>
                            <td class="text-slate-600">{{ $order->customer->full_name ?? $order->customer_name ?? 'Client inconnu' }}</td>
                            <td class="font-semibold text-slate-900">{{ number_format($order->total ?? 0, 0, ',', ' ') }} CFA</td>
                            <td><span class="status-pill {{ $order->status == 'pending' ? 'bg-amber-100 text-amber-700' : ($order->status == 'processing' ? 'bg-sky-100 text-sky-700' : ($order->status == 'delivered' ? 'bg-emerald-100 text-emerald-700' : ($order->status == 'cancelled' ? 'bg-rose-100 text-rose-700' : 'bg-violet-100 text-violet-700'))) }}">{{ ucfirst($order->status) }}</span></td>
                            <td class="text-slate-600">{{ $order->created_at ? $order->created_at->format('d/m/Y') : '-' }}</td>
                            <td>
                                <div class="admin-table-actions justify-end">
                                    <a href="{{ route('admin.orders.show', $order) }}" title="Voir"><i class="fas fa-eye"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-slate-200 px-5 py-4">{{ $orders->links() }}</div>
        @else
            <div class="empty-state">
                <i class="fas fa-shopping-cart text-4xl mb-4 text-slate-300"></i>
                <p class="text-lg font-semibold text-slate-700">Aucune commande trouvée</p>
            </div>
        @endif
    </div>
</div>
@endsection
