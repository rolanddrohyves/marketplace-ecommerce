@extends('layouts.app')

@section('title', 'Mon espace - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="section-kicker">Mon espace client</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Bonjour, {{ auth()->user()->name }}</h1>
            <p class="mt-2 text-slate-500">Suivez vos commandes et votre activité.</p>
        </div>
        <a href="{{ route('home') }}" class="btn-brand px-4 py-2.5 text-sm">
            <i class="fas fa-shopping-bag"></i> Continuer mes achats
        </a>
    </div>

    <nav class="marketplace-subnav" aria-label="Navigation client rapide">
        <a href="{{ route('customer.dashboard') }}" class="marketplace-subnav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge-high"></i> Tableau de bord</a>
        <a href="{{ route('customer.orders') }}" class="marketplace-subnav-link {{ request()->routeIs('customer.orders*') ? 'active' : '' }}"><i class="fas fa-box"></i> Mes commandes</a>
        <a href="{{ route('customer.wishlist') }}" class="marketplace-subnav-link {{ request()->routeIs('customer.wishlist') ? 'active' : '' }}"><i class="fas fa-heart"></i> Wishlist</a>
        <a href="{{ route('profile.show') }}" class="marketplace-subnav-link {{ request()->routeIs('profile.show') || request()->routeIs('profile.update') || request()->routeIs('profile.password') ? 'active' : '' }}"><i class="fas fa-user"></i> Mon profil</a>
    </nav>

    <div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="metric-card">
            <p class="metric-label">Commandes</p>
            <p class="metric-value">{{ $orderCount }}</p>
            <p class="metric-meta">Total validées</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Total dépensé</p>
            <p class="metric-value text-[var(--brand)]">{{ number_format($totalSpent, 0) }}</p>
            <p class="metric-meta">CFA</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Panier actuel</p>
            <p class="metric-value text-emerald-700">{{ collect(session('cart', []))->sum('quantity') }}</p>
            <p class="metric-meta">article(s)</p>
        </div>
    </div>

    <div class="surface overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <h2 class="text-lg font-bold text-slate-900">Mes dernières commandes</h2>
            <a href="{{ route('customer.orders') }}" class="text-sm font-semibold text-[var(--brand)] hover:text-[var(--brand-dark)]">Tout voir</a>
        </div>

        @forelse($orders as $order)
            <a href="{{ route('customer.orders.show', $order) }}" class="flex flex-col gap-2 border-b border-slate-100 px-5 py-4 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-bold text-slate-900">#{{ $order->order_number }}</p>
                    <p class="text-sm text-slate-500">{{ $order->vendor->name ?? 'Vendeur' }} · {{ $order->items->count() }} article(s)</p>
                </div>
                <div class="flex items-center gap-4 sm:text-right">
                    <span class="text-sm font-bold text-slate-900">{{ number_format($order->total, 0) }} CFA</span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($order->status) }}</span>
                </div>
            </a>
        @empty
            <div class="px-5 py-12 text-center">
                <i class="fas fa-receipt text-4xl text-slate-300"></i>
                <p class="mt-3 text-slate-500">Aucune commande pour le moment.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection