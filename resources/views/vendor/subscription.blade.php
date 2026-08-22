@extends('layouts.app')

@section('title', 'Abonnement - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="page-header">
        <div>
            <span class="section-kicker">Abonnement</span>
            <h1 class="page-title">Gestion de votre abonnement</h1>
            <p class="page-subtitle">Restez activé pour continuer à vendre sur la marketplace.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('vendor.dashboard') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Retour au dashboard
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
            <i class="fas fa-circle-exclamation mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="form-card">
            <h2 class="mb-4 text-xl font-black text-slate-900">Détails de la boutique</h2>

            <div class="space-y-4">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Boutique</div>
                    <div class="mt-2 text-lg font-semibold text-slate-900">{{ $vendor->name }}</div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <div class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Statut</div>
                        <div class="mt-2 text-sm font-semibold text-slate-900">
                            @if(($vendor->status ?? 'active') === 'active')
                                Active
                            @elseif(($vendor->status ?? 'active') === 'pending')
                                En attente
                            @elseif(($vendor->status ?? 'active') === 'suspended')
                                Suspendue
                            @else
                                Retirée
                            @endif
                        </div>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4">
                        <div class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Paiement</div>
                        <div class="mt-2 text-sm font-semibold text-slate-900">{{ $vendor->payment_status ?? 'paid' }}</div>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4">
                        <div class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Début</div>
                        <div class="mt-2 text-sm font-semibold text-slate-900">
                            {{ $vendor->subscription_starts_at ? $vendor->subscription_starts_at->format('d/m/Y') : '—' }}
                        </div>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4">
                        <div class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Expiration</div>
                        <div class="mt-2 text-sm font-semibold text-slate-900">
                            {{ $vendor->subscription_ends_at ? $vendor->subscription_ends_at->format('d/m/Y') : '—' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="form-card">
                <h3 class="mb-4 text-lg font-black text-slate-900">Plan Marketplace</h3>
                <div class="rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 p-5 ring-1 ring-amber-200">
                    <div class="text-xs font-bold uppercase tracking-[0.12em] text-amber-700">Abonnement mensuel</div>
                    <div class="mt-3 text-3xl font-black text-slate-900">10 000 CFA</div>
                    <ul class="mt-4 space-y-2 text-sm text-slate-600">
                        <li><i class="fas fa-check text-emerald-600 mr-2"></i> Accès à l’espace vendeur</li>
                        <li><i class="fas fa-check text-emerald-600 mr-2"></i> Liste illimitée de produits</li>
                        <li><i class="fas fa-check text-emerald-600 mr-2"></i> Suivi des commandes</li>
                        <li><i class="fas fa-check text-emerald-600 mr-2"></i> Statistiques et rapports</li>
                    </ul>
                </div>
            </div>

            <div class="form-card">
                <h3 class="mb-4 text-lg font-black text-slate-900">Actions</h3>
                <div class="space-y-3">
                    <form action="{{ route('vendor.subscription.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-brand w-full">
                            <i class="fas fa-credit-card"></i>
                            Payer avec Stripe
                        </button>
                    </form>

                    <form action="{{ route('vendor.subscription.renew') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-secondary w-full">
                            <i class="fas fa-check-circle"></i>
                            Renouvellement local / test
                        </button>
                    </form>

                    <form action="{{ route('vendor.subscription.cancel') }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment retirer votre boutique de la plateforme ?');">
                        @csrf
                        <button type="submit" class="btn-secondary w-full text-rose-700 border-rose-200 hover:bg-rose-50">
                            <i class="fas fa-user-slash"></i>
                            Retirer ma boutique
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
