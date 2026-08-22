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

    @php
        $vendorCollection = $vendors instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator
            ? $vendors->items()
            : ($vendors ?? collect());

        $operationalVendorsCount = collect($vendorCollection)->filter(fn($vendor) => is_object($vendor) && method_exists($vendor, 'isOperational') && $vendor->isOperational())->count();
        $activeVendorsCount = collect($vendorCollection)->filter(fn($vendor) => is_object($vendor) && (($vendor->status ?? 'active') === 'active'))->count();
        $pendingVendorsCount = collect($vendorCollection)->filter(fn($vendor) => is_object($vendor) && (($vendor->status ?? 'active') === 'pending'))->count();
        $suspendedVendorsCount = collect($vendorCollection)->filter(fn($vendor) => is_object($vendor) && (($vendor->status ?? 'active') === 'suspended'))->count();
        $withdrawnVendorsCount = collect($vendorCollection)->filter(fn($vendor) => is_object($vendor) && (($vendor->status ?? 'active') === 'withdrawn'))->count();
    @endphp

    <div class="kpi-strip mb-6">
        <div class="metric-card">
            <div class="metric-label">Vendeurs</div>
            <div class="metric-value">{{ $vendors->total() ?? 0 }}</div>
            <div class="metric-meta">Total inscrit</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Opérationnels</div>
            <div class="metric-value text-emerald-700">{{ $operationalVendorsCount }}</div>
            <div class="metric-meta">Boutiques ouvertes</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Actifs</div>
            <div class="metric-value text-sky-700">{{ $activeVendorsCount }}</div>
            <div class="metric-meta">Statut général</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">En attente</div>
            <div class="metric-value text-amber-700">{{ $pendingVendorsCount }}</div>
            <div class="metric-meta">Validation / paiement</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Suspendus</div>
            <div class="metric-value text-rose-700">{{ $suspendedVendorsCount }}</div>
            <div class="metric-meta">Abonnement bloqué</div>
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
                        <th>Fin abonnement</th>
                        <th>Statut</th>
                        <th>Produits</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vendors as $vendor)
                        @php
                            $isOperational = $vendor->isOperational();
                            $statusClass = 'bg-slate-100 text-slate-700';
                            $statusLabel = $vendor->status ?? 'pending';

                            if ($isOperational) {
                                $statusClass = 'bg-emerald-100 text-emerald-700';
                                $statusLabel = 'Opérationnel';
                            } elseif ($vendor->status === 'active') {
                                $statusClass = 'bg-emerald-100 text-emerald-700';
                                $statusLabel = 'Actif';
                            } elseif ($vendor->status === 'pending') {
                                $statusClass = 'bg-amber-100 text-amber-700';
                                $statusLabel = 'En attente';
                            } elseif ($vendor->status === 'suspended') {
                                $statusClass = 'bg-rose-100 text-rose-700';
                                $statusLabel = 'Suspendu';
                            } elseif ($vendor->status === 'withdrawn') {
                                $statusClass = 'bg-slate-200 text-slate-700';
                                $statusLabel = 'Retiré';
                            } elseif ($vendor->is_active && $vendor->is_verified) {
                                $statusClass = 'bg-emerald-100 text-emerald-700';
                                $statusLabel = 'Actif';
                            } elseif ($vendor->is_verified) {
                                $statusClass = 'bg-amber-100 text-amber-700';
                                $statusLabel = 'En attente';
                            } else {
                                $statusClass = 'bg-rose-100 text-rose-700';
                                $statusLabel = 'Inactif';
                            }
                        @endphp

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
                            <td class="text-slate-600">
                                @if($vendor->subscription_ends_at)
                                    <div class="font-semibold {{ $vendor->subscription_ends_at->isPast() ? 'text-rose-600' : ($vendor->subscription_ends_at->diffInDays(now()) <= 7 ? 'text-amber-600' : 'text-emerald-600') }}">
                                        {{ $vendor->subscription_ends_at->format('d/m/Y') }}
                                    </div>
                                    <div class="text-[11px] text-slate-500">{{ $vendor->subscription_ends_at->diffForHumans() }}</div>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td class="text-slate-600">{{ $vendor->products_count ?? 0 }}</td>
                            <td>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('admin.vendors.show', $vendor) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.vendors.edit', $vendor) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900" title="Modifier"><i class="fas fa-edit"></i></a>

                                    @if($vendor->status !== 'active' && !$vendor->deleted_at)
                                        <form action="{{ route('admin.vendors.approve', $vendor) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100" title="Valider"><i class="fas fa-check-circle"></i></button>
                                        </form>
                                    @endif

                                    @if($vendor->status === 'active')
                                        <form action="{{ route('admin.vendors.suspend', $vendor) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-100" title="Suspendre"><i class="fas fa-pause-circle"></i></button>
                                        </form>
                                    @elseif($vendor->status === 'suspended' || !$vendor->is_active)
                                        <form action="{{ route('admin.vendors.activate', $vendor) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100" title="Activer"><i class="fas fa-play-circle"></i></button>
                                        </form>
                                    @endif

                                    @if($vendor->status !== 'withdrawn' && !$vendor->deleted_at)
                                        <form action="{{ route('admin.vendors.withdraw', $vendor) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100" title="Retirer"><i class="fas fa-user-slash"></i></button>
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
