@extends('layouts.app')

@section('title', 'Gestion des clients - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="page-header">
        <div>
            <p class="section-kicker">Relation client</p>
            <h1 class="page-title">Gestion des clients</h1>
            <p class="page-subtitle">Analysez votre base clients, leur activité et leurs achats.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('vendor.customers.create') }}" class="btn-brand px-4 py-2.5 text-sm">
                <i class="fas fa-user-plus"></i>
                Ajouter un client
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="surface mb-6 border-l-4 border-l-emerald-500 bg-emerald-50/80 px-4 py-3 text-sm text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="form-card mb-6">
        <form method="GET" action="{{ route('vendor.customers.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="md:col-span-2">
                <label for="search" class="mb-1 block text-sm font-medium text-slate-700">Rechercher</label>
                <input type="text" name="search" id="search" placeholder="Nom, email, téléphone..." value="{{ request('search') }}" class="w-full">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-brand flex-1 px-4 py-2.5 text-sm">
                    <i class="fas fa-search"></i>
                    Rechercher
                </button>
                <a href="{{ route('vendor.customers.index') }}" class="btn-outline px-4 py-2.5 text-sm">
                    <i class="fas fa-undo"></i>
                </a>
            </div>
        </form>
    </div>

    <section class="mb-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="metric-card">
            <p class="metric-label">Total clients</p>
            <p class="metric-value text-[var(--brand)]">{{ $customers->total() ?? 0 }}</p>
            <p class="metric-meta">Personnes inscrites</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Avec commandes</p>
            <p class="metric-value text-emerald-700">{{ $customers->where('total_orders', '>', 0)->count() ?? 0 }}</p>
            <p class="metric-meta">Clients actifs</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Chiffre d'affaires</p>
            <p class="metric-value text-violet-700">{{ number_format($customers->sum('total_spent'), 0) }}</p>
            <p class="metric-meta">CFA généré</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Panier moyen</p>
            <p class="metric-value text-amber-700">
                @php
                    $totalCustomers = $customers->total();
                    $totalSpent = $customers->sum('total_spent');
                    $avgCart = $totalCustomers > 0 ? $totalSpent / $totalCustomers : 0;
                @endphp
                {{ number_format($avgCart, 0) }}
            </p>
            <p class="metric-meta">CFA par client</p>
        </div>
    </section>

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
            <a href="{{ route('vendor.customers.export', array_merge(request()->query(), ['format' => 'word'])) }}" class="export-btn"><i class="fas fa-file-word"></i> Word</a>
            <a href="{{ route('vendor.customers.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="export-btn gold"><i class="fas fa-file-excel"></i> Excel</a>
            <a href="{{ route('vendor.customers.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="export-btn rose"><i class="fas fa-file-pdf"></i> PDF</a>
            <button type="button" onclick="window.print()" class="export-btn primary"><i class="fas fa-print"></i> Imprimer</button>
        </div>
    </div>

    <div class="table-shell overflow-hidden">
        @if($customers->count() > 0)
            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                           <th>Client</th>
                           <th>Email</th>
                           <th>Téléphone</th>
                           <th>Ville</th>
                           <th>Inscription</th>
                           <th>Commandes</th>
                           <th>Dépenses</th>
                           <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                           <tr>
                               <td>
                                   <div class="flex items-center gap-3">
                                       <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-r from-[var(--brand)] to-emerald-500 text-xs font-bold text-white">
                                           {{ strtoupper(substr($customer->first_name, 0, 1)) }}{{ strtoupper(substr($customer->last_name, 0, 1)) }}
                                       </div>
                                       <div>
                                           <div class="font-semibold text-slate-900">{{ $customer->first_name }} {{ $customer->last_name }}</div>
                                           <div class="text-xs text-slate-500">ID: #{{ $customer->id }}</div>
                                       </div>
                                   </div>
                               </td>
                               <td class="text-sm text-slate-600">{{ $customer->email ?? 'N/A' }}</td>
                               <td class="text-sm text-slate-600">{{ $customer->phone ?? 'N/A' }}</td>
                               <td class="text-sm text-slate-600">{{ $customer->city ?? 'N/A' }}</td>
                               <td class="text-sm text-slate-600">{{ $customer->created_at ? $customer->created_at->format('d/m/Y') : '—' }}</td>
                               <td>
                                   <span class="status-pill {{ $customer->total_orders > 0 ? 'bg-sky-50 text-sky-700 border-sky-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                       {{ $customer->total_orders }}
                                   </span>
                               </td>
                               <td class="font-semibold text-emerald-700">{{ number_format($customer->total_spent, 0) }} CFA</td>
                               <td class="text-right">
                                   <div class="flex items-center justify-end gap-2">
                                       <a href="{{ route('vendor.customers.show', $customer) }}" class="rounded-lg border border-sky-200 bg-sky-50 px-2.5 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100" title="Voir">
                                           <i class="fas fa-eye"></i>
                                       </a>
                                       <a href="{{ route('vendor.customers.edit', $customer) }}" class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-100" title="Modifier">
                                           <i class="fas fa-edit"></i>
                                       </a>
                                       <form action="{{ route('vendor.customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');">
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
                {{ $customers->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-users text-4xl text-slate-300"></i>
                <p class="mt-4 text-lg font-semibold text-slate-700">Aucun client trouvé</p>
                <p class="mt-2 text-sm text-slate-500">Les clients apparaîtront ici une fois qu'ils auront passé des commandes.</p>
            </div>
        @endif
    </div>
</div>
@endsection