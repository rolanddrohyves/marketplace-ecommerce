@extends('layouts.app')

@section('title', 'Gestion des commandes - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="page-header">
        <div>
            <p class="section-kicker">Logistique</p>
            <h1 class="page-title">Gestion des commandes</h1>
            <p class="page-subtitle">Suivez le traitement, la livraison et les performances de vos ventes.</p>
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

    @if(isset($stats))
        <section class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-8">
            <div class="metric-card p-3">
                <p class="metric-label">Total</p>
                <p class="metric-value text-base text-slate-900">{{ $stats['total'] ?? 0 }}</p>
            </div>
            <div class="metric-card p-3">
                <p class="metric-label">En attente</p>
                <p class="metric-value text-base text-amber-700">{{ $stats['pending'] ?? 0 }}</p>
            </div>
            <div class="metric-card p-3">
                <p class="metric-label">Traitement</p>
                <p class="metric-value text-base text-sky-700">{{ $stats['processing'] ?? 0 }}</p>
            </div>
            <div class="metric-card p-3">
                <p class="metric-label">Prépa.</p>
                <p class="metric-value text-base text-indigo-700">{{ $stats['preparing'] ?? 0 }}</p>
            </div>
            <div class="metric-card p-3">
                <p class="metric-label">Prête</p>
                <p class="metric-value text-base text-violet-700">{{ $stats['ready'] ?? 0 }}</p>
            </div>
            <div class="metric-card p-3">
                <p class="metric-label">Expédiée</p>
                <p class="metric-value text-base text-cyan-700">{{ $stats['shipped'] ?? 0 }}</p>
            </div>
            <div class="metric-card p-3">
                <p class="metric-label">Livrée</p>
                <p class="metric-value text-base text-emerald-700">{{ $stats['delivered'] ?? 0 }}</p>
            </div>
            <div class="metric-card p-3">
                <p class="metric-label">Annulée</p>
                <p class="metric-value text-base text-red-700">{{ $stats['cancelled'] ?? 0 }}</p>
            </div>
        </section>
    @endif

    <div class="form-card mb-6">
        <form method="GET" action="{{ route('vendor.orders.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Statut</label>
                <select name="status" id="status" class="w-full">
                    <option value="">Tous les statuts</option>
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
                <label for="date_from" class="mb-1 block text-sm font-medium text-slate-700">Date début</label>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="w-full">
            </div>
            <div>
                <label for="date_to" class="mb-1 block text-sm font-medium text-slate-700">Date fin</label>
                <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="w-full">
            </div>
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label for="search" class="mb-1 block text-sm font-medium text-slate-700">Recherche</label>
                    <input type="text" name="search" id="search" placeholder="N° commande..." value="{{ request('search') }}" class="w-full">
                </div>
                <button type="submit" class="btn-brand px-4 py-2.5 text-sm">
                    <i class="fas fa-search"></i>
                </button>
                <a href="{{ route('vendor.orders.index') }}" class="btn-outline px-4 py-2.5 text-sm">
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
            <a href="{{ route('vendor.orders.export', array_merge(request()->query(), ['format' => 'word'])) }}" class="export-btn"><i class="fas fa-file-word"></i> Word</a>
            <a href="{{ route('vendor.orders.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="export-btn gold"><i class="fas fa-file-excel"></i> Excel</a>
            <a href="{{ route('vendor.orders.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="export-btn rose"><i class="fas fa-file-pdf"></i> PDF</a>
            <button type="button" onclick="window.print()" class="export-btn primary"><i class="fas fa-print"></i> Imprimer</button>
        </div>
    </div>

    <div class="table-shell overflow-hidden">
        @if(isset($orders) && $orders->count() > 0)
            <div class="overflow-x-auto">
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
                                   <div class="font-semibold text-slate-900">{{ $order->order_number }}</div>
                                   <div class="text-xs text-slate-500">{{ $order->items->count() ?? 0 }} article(s)</div>
                               </td>
                               <td>
                                   <div class="font-medium text-slate-800">{{ $order->customer->full_name ?? 'Client inconnu' }}</div>
                                   <div class="text-xs text-slate-500">{{ $order->customer->phone ?? 'Pas de téléphone' }}</div>
                               </td>
                               <td>
                                   <div class="font-bold text-slate-900">{{ number_format($order->total, 0) }} CFA</div>
                                   <div class="text-xs text-slate-500">{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'cash')) }}</div>
                               </td>
                               <td>
                                   <span class="status-pill
                                       @if($order->status == 'pending') bg-amber-50 text-amber-700 border-amber-200
                                       @elseif($order->status == 'processing') bg-sky-50 text-sky-700 border-sky-200
                                       @elseif($order->status == 'preparing') bg-indigo-50 text-indigo-700 border-indigo-200
                                       @elseif($order->status == 'ready') bg-violet-50 text-violet-700 border-violet-200
                                       @elseif($order->status == 'shipped') bg-cyan-50 text-cyan-700 border-cyan-200
                                       @elseif($order->status == 'delivered') bg-emerald-50 text-emerald-700 border-emerald-200
                                       @else bg-red-50 text-red-700 border-red-200 @endif">
                                       {{ ucfirst($order->status) }}
                                   </span>
                               </td>
                               <td>
                                   <div class="text-sm text-slate-600">
                                       {{ $order->ordered_at ? $order->ordered_at->format('d/m/Y H:i') : $order->created_at->format('d/m/Y H:i') }}
                                   </div>
                               </td>
                               <td class="text-right">
                                   <div class="flex items-center justify-end gap-2">
                                       <a href="{{ route('vendor.orders.show', $order) }}" class="rounded-lg border border-sky-200 bg-sky-50 px-2.5 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100" title="Voir">
                                           <i class="fas fa-eye"></i>
                                       </a>
                                       <a href="{{ route('vendor.orders.edit', $order) }}" class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-100" title="Modifier">
                                           <i class="fas fa-edit"></i>
                                       </a>
                                       <a href="{{ route('vendor.orders.invoice', $order) }}" target="_blank" class="rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100" title="Facture">
                                           <i class="fas fa-file-invoice"></i>
                                       </a>
                                       <a href="{{ route('vendor.orders.print', $order) }}" target="_blank" class="rounded-lg border border-violet-200 bg-violet-50 px-2.5 py-1.5 text-xs font-semibold text-violet-700 hover:bg-violet-100" title="Imprimer">
                                           <i class="fas fa-print"></i>
                                       </a>
                                       @if(!in_array($order->status, ['delivered', 'cancelled']))
                                           <form action="{{ route('vendor.orders.update-status', $order) }}" method="POST" onsubmit="return confirm('Confirmer la livraison de cette commande ?');">
                                               @csrf
                                               @method('PUT')
                                               <input type="hidden" name="status" value="delivered">
                                               <button type="submit" class="rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100" title="Valider la livraison">
                                                   <i class="fas fa-check-circle"></i>
                                               </button>
                                           </form>
                                       @endif
                                   </div>
                               </td>
                           </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                {{ $orders->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-receipt text-4xl text-slate-300"></i>
                <p class="mt-4 text-lg font-semibold text-slate-700">Aucune commande trouvée</p>
                <p class="mt-2 text-sm text-slate-500">Les commandes passées par vos clients apparaîtront ici.</p>
            </div>
        @endif
    </div>
</div>
@endsection