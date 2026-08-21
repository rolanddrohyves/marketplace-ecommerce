@extends('layouts.app')

@section('title', 'Rapports - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <a href="{{ route('vendor.dashboard') }}" class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
            <span class="section-kicker">Analyse</span>
            <h1 class="page-title">Rapports</h1>
            <p class="page-subtitle">Suivez vos performances et prenez des décisions plus vite.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3 mb-8">
        <div class="metric-card">
            <div class="metric-label">Chiffre d'affaires</div>
            <div class="metric-value">{{ number_format($currentRevenue ?? 0, 0, ',', ' ') }}</div>
            <div class="metric-meta">CFA • {{ (($currentRevenue ?? 0) >= ($previousRevenue ?? 0) ? '+' : '') }}{{ number_format(($currentRevenue ?? 0) - ($previousRevenue ?? 0), 0, ',', ' ') }} vs mois dernier</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Commandes</div>
            <div class="metric-value">{{ $currentOrderCount ?? 0 }}</div>
            <div class="metric-meta">{{ (($currentOrderCount ?? 0) - ($previousOrderCount ?? 0)) >= 0 ? '+' : '' }}{{ ($currentOrderCount ?? 0) - ($previousOrderCount ?? 0) }} vs mois dernier</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Nouveaux clients</div>
            <div class="metric-value">{{ $currentCustomerCount ?? 0 }}</div>
            <div class="metric-meta">{{ (($currentCustomerCount ?? 0) - ($previousCustomerCount ?? 0)) >= 0 ? '+' : '' }}{{ ($currentCustomerCount ?? 0) - ($previousCustomerCount ?? 0) }} vs mois dernier</div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <a href="{{ route('vendor.finance') }}" class="form-card block transition hover:-translate-y-0.5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-xl text-emerald-700">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Gestion financière</h3>
                    <p class="text-sm text-slate-500">Gains, pertes et dépenses</p>
                </div>
            </div>
        </a>

        <a href="{{ route('vendor.reports.sales') }}" class="form-card block transition hover:-translate-y-0.5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-xl text-amber-700">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Rapport des ventes</h3>
                    <p class="text-sm text-slate-500">Analyse détaillée de vos ventes</p>
                </div>
            </div>
        </a>

        <a href="{{ route('vendor.reports.products') }}" class="form-card block transition hover:-translate-y-0.5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-100 text-xl text-rose-700">
                    <i class="fas fa-boxes"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Rapport des produits</h3>
                    <p class="text-sm text-slate-500">Performances de vos produits</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
