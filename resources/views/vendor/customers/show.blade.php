@extends('layouts.app')

@section('title', 'Détails du client - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Clients</span>
            <h1 class="page-title">{{ $customer->first_name }} {{ $customer->last_name }}</h1>
            <p class="page-subtitle">Profil client et historique.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('vendor.customers.edit', $customer) }}" class="btn-brand">
                <i class="fas fa-edit"></i>
                Modifier
            </a>
            <a href="{{ route('vendor.customers.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="space-y-6">
            <div class="form-card">
                <h3 class="mb-4 text-lg font-bold text-slate-900">Informations générales</h3>
                <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Prénom</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $customer->first_name }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Nom</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $customer->last_name }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Email</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $customer->email ?? 'Non renseigné' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Téléphone</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $customer->phone ?? 'Non renseigné' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Ville</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $customer->city ?? 'Non renseignée' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Pays</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $customer->country ?? 'Non renseigné' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Date d'inscription</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-900">{{ $customer->created_at ? $customer->created_at->format('d/m/Y H:i') : '—' }}</dd>
                    </div>
                    <div class="md:col-span-2 rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Adresse</dt>
                        <dd class="mt-2 text-sm text-slate-700">{{ $customer->address ?? 'Non renseignée' }}</dd>
                    </div>
                    <div class="md:col-span-2 rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Notes</dt>
                        <dd class="mt-2 text-sm text-slate-700">{{ $customer->notes ?? 'Aucune note' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div class="metric-card">
                    <div class="metric-label">Commandes</div>
                    <div class="metric-value">{{ $customer->total_orders }}</div>
                    <div class="metric-meta">Total passées</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Dépenses</div>
                    <div class="metric-value">{{ number_format($customer->total_spent ?? 0, 0, ',', ' ') }}</div>
                    <div class="metric-meta">CFA</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Panier moyen</div>
                    <div class="metric-value">{{ number_format(($customer->total_orders > 0 ? ($customer->total_spent / $customer->total_orders) : 0), 0, ',', ' ') }}</div>
                    <div class="metric-meta">CFA</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Membre</div>
                    <div class="metric-value">{{ $customer->created_at->diffInDays() }}</div>
                    <div class="metric-meta">jours</div>
                </div>
            </div>

            <div class="form-card">
                <h3 class="mb-4 text-lg font-bold text-slate-900">Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('vendor.customers.edit', $customer) }}" class="btn-brand w-full">
                        <i class="fas fa-edit"></i>
                        Modifier le profil
                    </a>
                    <form action="{{ route('vendor.customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Supprimer ce client ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full rounded-2xl bg-red-600 px-4 py-3 font-semibold text-white transition hover:bg-red-700">
                            <i class="fas fa-trash mr-2"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
