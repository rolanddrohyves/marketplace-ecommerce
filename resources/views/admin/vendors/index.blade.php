@extends('layouts.app')

@section('title', 'Gestion des vendeurs - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Marketplace</span>
            <h1 class="page-title">Gestion des vendeurs</h1>
            <p class="page-subtitle">Supervision premium de tous les partenaires commerciaux.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.vendors.create') }}" class="btn-brand">
                <i class="fas fa-plus"></i>
                Nouveau vendeur
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="kpi-strip mb-6">
        <div class="metric-card">
            <div class="metric-label">Vendeurs</div>
            <div class="metric-value">{{ $vendors->total() ?? 0 }}</div>
            <div class="metric-meta">Total inscrit</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Actifs</div>
            <div class="metric-value text-emerald-700">{{ collect($vendors)->filter(fn($vendor) => ($vendor->is_active ?? false) && ($vendor->is_verified ?? false))->count() }}</div>
            <div class="metric-meta">Plateforme ouverte</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">En attente</div>
            <div class="metric-value text-amber-700">{{ collect($vendors)->filter(fn($vendor) => !($vendor->is_verified ?? false))->count() }}</div>
            <div class="metric-meta">Validation requise</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Suspendus</div>
            <div class="metric-value text-rose-700">{{ collect($vendors)->filter(fn($vendor) => !($vendor->is_active ?? false))->count() }}</div>
            <div class="metric-meta">À réactiver</div>
        </div>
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
            <a href="{{ route('admin.vendors.export', array_merge(request()->query(), ['format' => 'word'])) }}" class="export-btn"><i class="fas fa-file-word"></i> Word</a>
            <a href="{{ route('admin.vendors.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="export-btn gold"><i class="fas fa-file-excel"></i> Excel</a>
            <a href="{{ route('admin.vendors.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="export-btn rose"><i class="fas fa-file-pdf"></i> PDF</a>
            <button type="button" onclick="window.print()" class="export-btn primary"><i class="fas fa-print"></i> Imprimer</button>
        </div>
    </div>

    <div class="table-shell">
        @if(isset($vendors) && $vendors->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Vendeur</th>
                        <th>Email</th>
                        <th>Ville</th>
                        <th>Inscription</th>
                        <th>Statut</th>
                        <th>Produits</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vendors as $vendor)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-emerald-600 to-slate-800 text-sm font-black text-white">
                                        {{ strtoupper(substr($vendor->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $vendor->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $vendor->phone ?? 'Pas de téléphone' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-slate-600">{{ $vendor->email }}</td>
                            <td class="text-slate-600">{{ $vendor->city ?? 'N/A' }}</td>
                            <td class="text-slate-600">{{ $vendor->created_at ? $vendor->created_at->format('d/m/Y') : '—' }}</td>
                            <td>
                                <span class="status-pill {{ ($vendor->is_active && $vendor->is_verified) ? 'bg-emerald-100 text-emerald-700' : (($vendor->is_verified) ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                    {{ ($vendor->is_active && $vendor->is_verified) ? 'Actif' : (($vendor->is_verified) ? 'En attente' : 'Inactif') }}
                                </span>
                            </td>
                            <td class="text-slate-600">{{ $vendor->products_count ?? 0 }}</td>
                            <td>
                                <div class="admin-table-actions">
                                    <a href="{{ route('admin.vendors.show', $vendor) }}" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.vendors.edit', $vendor) }}" title="Modifier"><i class="fas fa-edit"></i></a>
                                    @if(!$vendor->is_verified)
                                        <form action="{{ route('admin.vendors.approve', $vendor) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="Valider"><i class="fas fa-check-circle"></i></button>
                                        </form>
                                    @endif
                                    @if($vendor->is_active)
                                        <form action="{{ route('admin.vendors.suspend', $vendor) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="Suspendre"><i class="fas fa-pause-circle"></i></button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.vendors.activate', $vendor) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="Activer"><i class="fas fa-play-circle"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-slate-200 px-5 py-4">{{ $vendors->links() }}</div>
        @else
            <div class="empty-state">
                <i class="fas fa-store text-4xl mb-4 text-slate-300"></i>
                <p class="text-lg font-semibold text-slate-700">Aucun vendeur trouvé</p>
            </div>
        @endif
    </div>
</div>
@endsection
