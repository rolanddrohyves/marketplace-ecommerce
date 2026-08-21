@extends('layouts.app')

@section('title', 'Gestion financière - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="page-header">
        <div>
            <a href="{{ route('vendor.reports') }}" class="text-sm font-semibold text-[var(--brand)] hover:text-[var(--brand-dark)]">← Rapports</a>
            <p class="section-kicker mt-4">Finance</p>
            <h1 class="page-title">Gestion financière</h1>
            <p class="page-subtitle">Résultats du {{ $dateFrom->format('d/m/Y') }} au {{ $dateTo->format('d/m/Y') }}</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('vendor.finance.expenses') }}" class="btn-outline px-4 py-2.5 text-sm">
                <i class="fas fa-wallet"></i>
                Dépenses
            </a>
            <a href="{{ route('vendor.finance.sales') }}" class="btn-brand px-4 py-2.5 text-sm">
                <i class="fas fa-chart-line"></i>
                Ventes
            </a>
        </div>
    </header>

    <form method="GET" class="form-card mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
        <div>
            <label for="date_from" class="mb-1 block text-sm font-medium text-slate-700">Du</label>
            <input id="date_from" type="date" name="date_from" value="{{ request('date_from', $dateFrom->format('Y-m-d')) }}" class="w-full">
        </div>
        <div>
            <label for="date_to" class="mb-1 block text-sm font-medium text-slate-700">Au</label>
            <input id="date_to" type="date" name="date_to" value="{{ request('date_to', $dateTo->format('Y-m-d')) }}" class="w-full">
        </div>
        <div class="flex items-end">
            <button class="btn-brand w-full px-4 py-2.5 text-sm">Filtrer la période</button>
        </div>
    </form>

    <section class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="metric-card">
            <p class="metric-label">Chiffre d’affaires</p>
            <p class="metric-value text-[var(--brand)]">{{ number_format($sales, 0) }}</p>
            <p class="metric-meta">CFA</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Coût produits</p>
            <p class="metric-value text-slate-900">{{ number_format($cost, 0) }}</p>
            <p class="metric-meta">CFA</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Marge brute</p>
            <p class="metric-value text-emerald-700">{{ number_format($sales - $cost, 0) }}</p>
            <p class="metric-meta">CFA</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Dépenses</p>
            <p class="metric-value text-red-700">{{ number_format($expenses, 0) }}</p>
            <p class="metric-meta">CFA payés</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Bénéfice net</p>
            <p class="metric-value {{ $sales - $cost - $expenses >= 0 ? 'text-emerald-700' : 'text-red-700' }}">{{ number_format($sales - $cost - $expenses, 0) }}</p>
            <p class="metric-meta">CFA</p>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <div class="surface p-5 sm:p-6">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Performance</p>
                    <h2 class="mt-1 text-xl font-black text-slate-900">Évolution des ventes</h2>
                </div>
                <span class="text-sm font-medium text-slate-500">{{ $ordersCount }} commande(s)</span>
            </div>

            @php($maxSales = max(1, (float) $salesByDay->max('total')))
            <div class="flex h-60 items-end gap-2 border-b border-slate-200 pb-2">
                @forelse($salesByDay as $day)
                    <div class="flex min-w-0 flex-1 flex-col items-center justify-end gap-2" title="{{ number_format($day->total, 0) }} CFA">
                        <div class="w-full rounded-t-2xl bg-gradient-to-t from-[var(--brand)] to-emerald-400" style="height: {{ max(8, $day->total / $maxSales * 100) }}%"></div>
                        <span class="truncate text-[10px] font-medium text-slate-500">{{ \Carbon\Carbon::parse($day->day)->format('d/m') }}</span>
                    </div>
                @empty
                    <p class="m-auto text-sm text-slate-500">Aucune vente sur cette période.</p>
                @endforelse
            </div>
        </div>

        <div class="surface p-5 sm:p-6">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Dépenses</p>
                    <h2 class="mt-1 text-xl font-black text-slate-900">Dernières dépenses</h2>
                </div>
                <a href="{{ route('vendor.finance.expenses') }}" class="text-sm font-semibold text-[var(--brand)] hover:text-[var(--brand-dark)]">Tout voir</a>
            </div>

            <div class="space-y-3">
                @forelse($recentExpenses as $expense)
                    <div class="flex items-center justify-between gap-3 border-b border-slate-200 pb-3 last:border-0 last:pb-0">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $expense->title }}</p>
                            <p class="text-sm text-slate-500">{{ $expense->category->name ?? 'Sans catégorie' }} · {{ $expense->expense_date->format('d/m/Y') }}</p>
                        </div>
                        <strong class="text-base font-bold text-red-600">-{{ number_format($expense->amount, 0) }} CFA</strong>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-slate-500">Aucune dépense enregistrée.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
