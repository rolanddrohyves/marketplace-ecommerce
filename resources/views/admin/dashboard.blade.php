@extends('layouts.app')

@section('title', 'Dashboard Admin - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="section-kicker">Super-admin</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">
                <i class="fas fa-crown mr-2 text-amber-500"></i> Dashboard global
            </h1>
            <p class="mt-2 text-slate-500">Vue d’ensemble de la plateforme</p>
        </div>

        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.12em] text-emerald-700">
            <i class="fas fa-circle text-[8px]"></i> Système en ligne
        </span>
    </header>

    <nav class="marketplace-subnav" aria-label="Navigation admin rapide">
        <a href="{{ route('admin.dashboard') }}" class="marketplace-subnav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge-high"></i> Tableau de bord</a>
        <a href="{{ route('admin.vendors.index') }}" class="marketplace-subnav-link {{ request()->routeIs('admin.vendors.*') ? 'active' : '' }}"><i class="fas fa-store"></i> Vendeurs</a>
        <a href="{{ route('admin.subscription-alerts.index') }}" class="marketplace-subnav-link {{ request()->routeIs('admin.subscription-alerts.*') ? 'active' : '' }}"><i class="fas fa-bell"></i> Alertes</a>
        <a href="{{ route('admin.users.index') }}" class="marketplace-subnav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Utilisateurs</a>
        <a href="{{ route('admin.products.index') }}" class="marketplace-subnav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="fas fa-box-open"></i> Produits</a>
        <a href="{{ route('admin.orders.index') }}" class="marketplace-subnav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="fas fa-bag-shopping"></i> Commandes</a>
        <a href="{{ route('admin.categories.index') }}" class="marketplace-subnav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="fas fa-tags"></i> Catégories</a>
        <a href="{{ route('admin.settings') }}" class="marketplace-subnav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="fas fa-sliders"></i> Paramètres</a>
    </nav>

    @php
        $salesChart = $chartData['values'] ?? [34, 42, 52, 61, 79, 68, 94];
        $salesLabels = $chartData['labels'] ?? ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
        $maxChart = max($salesChart) ?: 1;
        $platformRevenue = $totalRevenue ?? 18500000;
        $platformGross = $platformRevenue * 0.72;
        $platformCosts = $platformRevenue - $platformGross;

        $vendorChartLabels = $vendorChartData['labels'] ?? ['Vendeur 1', 'Vendeur 2', 'Vendeur 3', 'Vendeur 4', 'Vendeur 5'];
        $vendorChartValues = $vendorChartData['values'] ?? [0, 0, 0, 0, 0];
        $vendorMaxValue = max($vendorChartValues) > 0 ? max($vendorChartValues) : 1;
    @endphp

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="metric-card">
            <p class="metric-label">Utilisateurs</p>
            <p class="metric-value">{{ $totalUsers ?? 0 }}</p>
            <p class="metric-meta">{{ $totalVendors ?? 0 }} vendeurs · {{ $totalCustomers ?? 0 }} clients</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Vendeurs</p>
            <p class="metric-value text-violet-700">{{ $totalVendorsAccounts ?? 0 }}</p>
            <p class="metric-meta">{{ $activeVendors ?? 0 }} actifs · {{ $pendingVendors ?? 0 }} en attente</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Produits</p>
            <p class="metric-value text-emerald-700">{{ $totalProducts ?? 0 }}</p>
            <p class="metric-meta">{{ $activeProducts ?? 0 }} actifs · {{ $productsOutOfStock ?? 0 }} rupture</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">CA total</p>
            <p class="metric-value text-amber-700">{{ number_format($platformRevenue, 0) }}</p>
            <p class="metric-meta">CFA · aujourd’hui {{ number_format($dailyRevenue ?? 0, 0) }} CFA</p>
        </div>
    </section>

    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="surface p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Commandes</p>
            <p class="mt-3 text-2xl font-black text-slate-900">{{ $totalOrders ?? 0 }}</p>
            <p class="mt-1 text-sm text-yellow-700">{{ $pendingOrders ?? 0 }} en attente</p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Livrées</p>
            <p class="mt-3 text-2xl font-black text-slate-900">{{ $completedOrders ?? 0 }}</p>
            <p class="mt-1 text-sm text-emerald-700">{{ $totalOrders > 0 ? round(($completedOrders ?? 0) / $totalOrders * 100) : 0 }}% du total</p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Catégories</p>
            <p class="mt-3 text-2xl font-black text-slate-900">{{ $totalCategories ?? 0 }}</p>
            <p class="mt-1 text-sm text-emerald-700">{{ $activeCategories ?? 0 }} actives</p>
        </div>
        <div class="surface p-4">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Panier moyen</p>
            <p class="mt-3 text-2xl font-black text-slate-900">{{ number_format($averageCart ?? 0, 0) }} CFA</p>
            <p class="mt-1 text-sm text-sky-700">Mensuel {{ number_format($monthlyRevenue ?? 0, 0) }} CFA</p>
        </div>
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[1.45fr_0.95fr]">
        <div class="surface p-5 sm:p-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Evolution</p>
                    <h2 class="mt-1 text-xl font-black text-slate-900">Ventes de la plateforme</h2>
                </div>
                <div class="flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                    <span class="inline-block h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                    7 derniers jours
                </div>
            </div>

            <div class="mt-8 flex h-64 items-end gap-3">
                @foreach($salesChart as $index => $value)
                    <div class="flex flex-1 flex-col items-center gap-3">
                        <div class="w-full rounded-t-2xl bg-gradient-to-t from-blue-700 to-blue-400" style="height: {{ ($value / $maxChart) * 100 }}%; min-height: 24px;"></div>
                        <span class="text-xs font-medium text-slate-500">{{ $salesLabels[$index] ?? 'J' }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="surface p-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Performance</p>
                    <h2 class="mt-1 text-xl font-black text-slate-900">P&L global</h2>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Healthy</span>
            </div>

            <div class="mt-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <span class="text-sm text-slate-600">Revenus</span>
                    <span class="text-base font-bold text-slate-900">{{ number_format($platformRevenue, 0) }} CFA</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <span class="text-sm text-slate-600">Frais</span>
                    <span class="text-base font-bold text-slate-900">-{{ number_format($platformCosts, 0) }} CFA</span>
                </div>
                <div class="flex items-center justify-between pt-2">
                    <span class="text-sm text-slate-600">Bénéfice grossier</span>
                    <span class="text-xl font-black text-emerald-700">{{ number_format($platformGross, 0) }} CFA</span>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="surface overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="text-lg font-black text-slate-900">Activité récente</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-[var(--brand)] hover:text-[var(--brand-dark)]">Voir tout</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Vendeur</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Commandes</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">CA</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-800">TechHub Côte d’Ivoire</td>
                            <td class="px-4 py-3 text-sm text-slate-600">145</td>
                            <td class="px-4 py-3 text-sm font-semibold text-slate-900">4 200 000 CFA</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-800">Digital Store</td>
                            <td class="px-4 py-3 text-sm text-slate-600">98</td>
                            <td class="px-4 py-3 text-sm font-semibold text-slate-900">2 860 000 CFA</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-800">SmartWorld</td>
                            <td class="px-4 py-3 text-sm text-slate-600">74</td>
                            <td class="px-4 py-3 text-sm font-semibold text-slate-900">2 130 000 CFA</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-4">
            <div class="surface p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Points d’attention</p>
                <div class="mt-4 space-y-3">
                    <div class="rounded-2xl bg-amber-50 p-3 text-sm text-amber-800">
                        <div class="flex items-center justify-between"><span>Vendeurs en attente</span><strong>{{ $pendingVendors ?? 0 }}</strong></div>
                    </div>
                    <div class="rounded-2xl bg-red-50 p-3 text-sm text-red-700">
                        <div class="flex items-center justify-between"><span>Produits rupture</span><strong>{{ $productsOutOfStock ?? 0 }}</strong></div>
                    </div>
                    <div class="rounded-2xl bg-emerald-50 p-3 text-sm text-emerald-800">
                        <div class="flex items-center justify-between"><span>Commandes livrées</span><strong>{{ $completedOrders ?? 0 }}</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="surface p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-900">
                <i class="fas fa-store text-purple-600 mr-2"></i>
                Top 5 vendeurs (CA)
            </h3>

            <div class="h-64 flex items-end justify-between space-x-2">
                @foreach($vendorChartLabels as $index => $label)
                    <div class="flex flex-1 flex-col items-center">
                        <div class="w-full rounded-t bg-purple-500 transition-all duration-500" style="height: {{ ($vendorChartValues[$index] / $vendorMaxValue * 100) }}%; min-height: 4px;"></div>
                        <span class="mt-2 text-xs text-gray-500">{{ substr($label, 0, 10) }}</span>
                        <span class="text-xs font-semibold text-gray-700">{{ number_format($vendorChartValues[$index], 0) }}</span>
                    </div>
                @endforeach
            </div>

            @if(max($vendorChartValues) == 0)
                <p class="mt-4 text-center text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    Aucun vendeur enregistré
                </p>
            @endif
        </div>

        <div class="surface p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-900">
                <i class="fas fa-clock text-purple-600 mr-2"></i>
                Activités récentes
            </h3>

            @if(isset($recentActivity) && count($recentActivity) > 0)
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    @foreach($recentActivity as $activity)
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <span class="inline-block rounded-full bg-{{ $activity['color'] }}-100 p-2">
                                    <i class="{{ $activity['icon'] }} text-{{ $activity['color'] }}-600"></i>
                                </span>
                            </div>
                            <div>
                                <p class="text-sm text-gray-800">{{ $activity['message'] }}</p>
                                <p class="text-xs text-gray-400">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $activity['time'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    Aucune activité récente
                </p>
            @endif
        </div>
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="surface p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-900">
                <i class="fas fa-trophy text-yellow-500 mr-2"></i>
                Meilleurs produits
            </h3>

            @if(isset($bestSellers) && $bestSellers->count() > 0)
                <div class="space-y-4">
                    @foreach($bestSellers as $product)
                        <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-3 last:border-0 last:pb-0">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500">
                                    <i class="fas fa-store mr-1"></i>
                                    {{ $product->vendor->name ?? 'Vendeur' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-blue-600">
                                    {{ number_format($product->price, 0) }} CFA
                                </p>
                                <p class="text-xs text-gray-500">
                                    <i class="fas fa-shopping-bag mr-1"></i>
                                    {{ $product->sales_count }} vendus
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    Aucun produit vendu
                </p>
            @endif
        </div>

        <div class="surface p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-900">
                <i class="fas fa-user-plus text-green-600 mr-2"></i>
                Derniers vendeurs inscrits
            </h3>

            @if(isset($recentVendors) && $recentVendors->count() > 0)
                <div class="space-y-4">
                    @foreach($recentVendors as $vendor)
                        <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-3 last:border-0 last:pb-0">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $vendor->name }}</p>
                                <p class="text-xs text-gray-500">
                                    <i class="fas fa-envelope mr-1"></i>
                                    {{ $vendor->email }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-[10px] font-semibold
                                    @if($vendor->is_verified && $vendor->is_active) bg-green-100 text-green-800
                                    @elseif(!$vendor->is_verified) bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    @if($vendor->is_verified && $vendor->is_active)
                                        <i class="fas fa-check-circle mr-1"></i> Actif
                                    @elseif(!$vendor->is_verified)
                                        <i class="fas fa-clock mr-1"></i> En attente
                                    @else
                                        <i class="fas fa-times-circle mr-1"></i> Inactif
                                    @endif
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    Aucun vendeur inscrit
                </p>
            @endif
        </div>
    </section>
</div>
@endsection
