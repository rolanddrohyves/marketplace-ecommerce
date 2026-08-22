@extends('layouts.app')

@section('title', 'Détails vendeur - ' . config('app.name'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Vendeurs</span>
            <h1 class="page-title">{{ $vendor->name }}</h1>
            <p class="page-subtitle">Profil partenaire et activité commerciale.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.vendors.edit', $vendor) }}" class="btn-brand"><i class="fas fa-edit"></i> Modifier</a>
            <a href="{{ route('admin.vendors.index') }}" class="btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="form-card">
            <h3 class="mb-4 text-lg font-black text-slate-900">Informations</h3>
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Nom</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $vendor->name }}</dd></div>
                <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Email</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $vendor->email }}</dd></div>
                <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Téléphone</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $vendor->phone ?? 'Non renseigné' }}</dd></div>
                <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Ville</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $vendor->city ?? 'Non renseignée' }}</dd></div>
                <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Date d'inscription</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $vendor->created_at ? $vendor->created_at->format('d/m/Y H:i') : '—' }}</dd></div>
                <div class="md:col-span-2 rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Adresse</dt><dd class="mt-2 text-sm text-slate-700">{{ $vendor->address ?? 'Non renseignée' }}</dd></div>
                <div class="md:col-span-2 rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Description</dt><dd class="mt-2 text-sm text-slate-700">{{ $vendor->description ?? 'Aucune description' }}</dd></div>
            </dl>
        </div>
        <div class="space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div class="metric-card"><div class="metric-label">Produits</div><div class="metric-value">{{ $vendor->products_count ?? 0 }}</div><div class="metric-meta">Catalogue</div></div>
                <div class="metric-card"><div class="metric-label">Commission</div><div class="metric-value">{{ number_format($vendor->commission_rate ?? 0, 2) }}%</div><div class="metric-meta">Taux</div></div>
            </div>
            <div class="form-card">
                <h3 class="mb-4 text-lg font-black text-slate-900">Statut</h3>
                <div class="space-y-3">
                    @php $isOperational = $vendor->isOperational(); @endphp
                    <span class="status-pill {{ $isOperational ? 'bg-emerald-100 text-emerald-700' : (($vendor->is_verified) ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                        {{ $isOperational ? 'Opérationnel' : (($vendor->status === 'active' ? 'Actif' : (($vendor->is_verified) ? 'En attente' : 'Inactif'))) }}
                    </span>
                    <p class="text-sm text-slate-500">
                        @if($isOperational)
                            Cette boutique est active, vérifiée et autorisée à vendre sur la plateforme.
                        @else
                            Cette boutique n’est pas encore opérationnelle sur la plateforme.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
