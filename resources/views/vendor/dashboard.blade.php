@extends('layouts.app')

@section('title', 'Dashboard Vendeur - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="section-kicker">Espace vendeur</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Performance boutique</h1>
            <p class="mt-2 text-slate-500">Bienvenue, {{ $vendor->name ?? 'Vendeur' }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.12em] text-emerald-700">
                <i class="fas fa-circle text-[8px] mr-2"></i> En ligne
            </span>
            <a href="{{ route('vendor.products.create') }}" class="btn-brand px-4 py-2.5 text-sm">
                <i class="fas fa-plus"></i> Nouveau produit
            </a>
        </div>
    </header>

    <nav class="marketplace-subnav" aria-label="Navigation vendeur rapide">
        <a href="{{ route('vendor.dashboard') }}" class="marketplace-subnav-link {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge-high"></i> Tableau de bord</a>
        <a href="{{ route('vendor.products.index') }}" class="marketplace-subnav-link {{ request()->routeIs('vendor.products.*') ? 'active' : '' }}"><i class="fas fa-box-open"></i> Produits</a>
        <a href="{{ route('vendor.orders.index') }}" class="marketplace-subnav-link {{ request()->routeIs('vendor.orders.*') ? 'active' : '' }}"><i class="fas fa-bag-shopping"></i> Commandes</a>
        <a href="{{ route('vendor.customers.index') }}" class="marketplace-subnav-link {{ request()->routeIs('vendor.customers.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Clients</a>
        <a href="{{ route('vendor.pos.index') }}" class="marketplace-subnav-link {{ request()->routeIs('vendor.pos.*') ? 'active' : '' }}"><i class="fas fa-cash-register"></i> POS</a>
        <a href="{{ route('vendor.finance') }}" class="marketplace-subnav-link {{ request()->routeIs('vendor.finance*') ? 'active' : '' }}"><i class="fas fa-chart-line"></i> Finance</a>
        <a href="{{ route('vendor.subscription') }}" class="marketplace-subnav-link {{ request()->routeIs('vendor.subscription*') ? 'active' : '' }}"><i class="fas fa-credit-card"></i> Abonnement</a>
        <a href="{{ route('vendor.reports') }}" class="marketplace-subnav-link {{ request()->routeIs('vendor.reports*') ? 'active' : '' }}"><i class="fas fa-file-lines"></i> Rapports</a>
    </nav>

    <div class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <span class="font-semibold text-slate-900">Statut boutique :</span>
                <span class="ml-2 rounded-full px-2.5 py-1 text-xs font-semibold
                    @if(($vendor->status ?? 'active') === 'active') bg-emerald-100 text-emerald-700
                    @elseif(($vendor->status ?? 'active') === 'pending') bg-amber-100 text-amber-700
                    @elseif(($vendor->status ?? 'active') === 'suspended') bg-rose-100 text-rose-700
                    @else bg-slate-200 text-slate-700 @endif">
                    {{
                        ($vendor->status ?? 'active') === 'active' ? 'Active' :
                        (($vendor->status ?? 'active') === 'pending' ? 'En attente' :
                        (($vendor->status ?? 'active') === 'suspended' ? 'Suspendue' : 'Retirée'))
                    }}
                </span>
            </div>
            <div class="text-slate-500">
                Paiement : {{ $vendor->payment_status ?? 'paid' }}
            </div>
        </div>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="metric-card">
            <p class="metric-label">Produits</p>
            <p class="metric-value">{{ $totalProducts ?? 0 }}</p>
            <p class="metric-meta">En boutique</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Commandes</p>
            <p class="metric-value text-violet-700">{{ $totalOrders ?? 0 }}</p>
            <p class="metric-meta">Total validées</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Chiffre d'affaires</p>
            <p class="metric-value text-emerald-700">{{ number_format($totalRevenue ?? 0, 0) }}</p>
            <p class="metric-meta">CFA</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Clients</p>
            <p class="metric-value text-amber-700">{{ $totalCustomers ?? 0 }}</p>
            <p class="metric-meta">Actifs</p>
        </div>
    </section>

    @php
        $salesValue = $salesData['values'] ?? [42, 58, 64, 78, 72, 92, 96];
        $salesLabels = $salesData['labels'] ?? ['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'];
        $maxSale = max($salesValue) ?: 1;
        $gross = $totalRevenue ?? 2450000;
        $expenses = ($gross * 0.38);
        $profit = $gross - $expenses;
        $margin = $gross > 0 ? round(($profit / $gross) * 100) : 0;
    @endphp

    <section class="mt-8 grid gap-6 xl:grid-cols-[1.45fr_0.95fr]">
        <div class="surface p-5 sm:p-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Evolution</p>
                    <h2 class="mt-1 text-xl font-black text-slate-900">Ventes sur 7 jours</h2>
                </div>
                <div class="flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                    <span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-600"></span>
                    Performance commerciale
                </div>
            </div>

            <div class="mt-8 flex h-64 items-end gap-3">
                @foreach($salesValue as $index => $value)
                    <div class="flex flex-1 flex-col items-center gap-3">
                        <div class="w-full rounded-t-2xl bg-gradient-to-t from-emerald-700 to-emerald-400" style="height: {{ ($value / $maxSale) * 100 }}%; min-height: 24px;"></div>
                        <span class="text-xs font-medium text-slate-500">{{ $salesLabels[$index] ?? 'J' }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="surface p-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">P&L</p>
                    <h2 class="mt-1 text-xl font-black text-slate-900">Profit & Loss</h2>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">{{ $margin }}% marge</span>
            </div>

            <div class="mt-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <span class="text-sm text-slate-600">Revenus</span>
                    <span class="text-base font-bold text-slate-900">{{ number_format($gross, 0) }} CFA</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <span class="text-sm text-slate-600">Dépenses</span>
                    <span class="text-base font-bold text-slate-900">-{{ number_format($expenses, 0) }} CFA</span>
                </div>
                <div class="flex items-center justify-between pt-2">
                    <span class="text-sm text-slate-600">Bénéfice net</span>
                    <span class="text-xl font-black text-emerald-700">{{ number_format($profit, 0) }} CFA</span>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="surface overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="text-lg font-black text-slate-900">Commandes récentes</h2>
                <a href="{{ route('vendor.orders.index') }}" class="text-sm font-semibold text-[var(--brand)] hover:text-[var(--brand-dark)]">Voir tout</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Client</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Montant</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-800">Kouassi A.</td>
                            <td class="px-4 py-3 text-sm font-semibold text-slate-900">620 000 CFA</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Livré</span></td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-800">Soro M.</td>
                            <td class="px-4 py-3 text-sm font-semibold text-slate-900">180 000 CFA</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">En cours</span></td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-800">Yao K.</td>
                            <td class="px-4 py-3 text-sm font-semibold text-slate-900">840 000 CFA</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Livré</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-4">
            <div class="surface p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Top produits</p>
                <ul class="mt-4 space-y-4">
                    <li class="flex items-center justify-between gap-3">
                        <span class="text-sm font-medium text-slate-700">MacBook Air M3</span>
                        <span class="text-sm font-bold text-slate-900">258</span>
                    </li>
                    <li class="flex items-center justify-between gap-3">
                        <span class="text-sm font-medium text-slate-700">AirPods Pro</span>
                        <span class="text-sm font-bold text-slate-900">192</span>
                    </li>
                    <li class="flex items-center justify-between gap-3">
                        <span class="text-sm font-medium text-slate-700">iPhone 15 Pro</span>
                        <span class="text-sm font-bold text-slate-900">142</span>
                    </li>
                </ul>
            </div>

            <div class="surface p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Reste à gérer</p>
                <div class="mt-4 space-y-3">
                    <div class="rounded-2xl bg-amber-50 p-3 text-sm text-amber-800">
                        <div class="flex items-center justify-between"><span>Livraisons en attente</span><strong>12</strong></div>
                    </div>
                    <div class="rounded-2xl bg-emerald-50 p-3 text-sm text-emerald-800">
                        <div class="flex items-center justify-between"><span>Commandes payées</span><strong>84%</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
