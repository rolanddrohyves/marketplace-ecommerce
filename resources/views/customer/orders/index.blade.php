@extends('layouts.app')

@section('title', 'Mes commandes - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="section-kicker">Mon espace client</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Mes commandes</h1>
            <p class="mt-2 text-slate-500">Suivez en temps réel l’état de vos achats.</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="btn-brand px-4 py-2.5 text-sm">
            <i class="fas fa-arrow-left"></i> Retour au tableau de bord
        </a>
    </div>

    @if($orders->count())
        <div class="surface overflow-hidden">
            <div class="table-shell">
                <table>
                    <thead>
                        <tr>
                            <th>Commande</th>
                            <th>Vendeur</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="font-bold text-slate-900">#{{ $order->order_number }}</td>
                                <td>{{ $order->vendor->name ?? 'Vendeur' }}</td>
                                <td>{{ $order->ordered_at ? $order->ordered_at->format('d/m/Y H:i') : '—' }}</td>
                                <td class="font-bold text-slate-900">{{ number_format($order->total, 0) }} CFA</td>
                                <td>
                                    <span class="status-pill">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('customer.orders.show', $order) }}" class="btn-secondary px-3 py-2 text-xs">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @else
        <div class="surface p-12 text-center">
            <i class="fas fa-receipt text-5xl text-slate-300"></i>
            <p class="mt-4 text-lg font-medium text-slate-700">Aucune commande pour le moment.</p>
            <p class="mt-2 text-slate-500">Explorez nos meilleures offres et passez votre première commande.</p>
            <a href="{{ route('home') }}" class="btn-brand mt-6 px-5 py-3">
                <i class="fas fa-shopping-bag"></i> Découvrir les produits
            </a>
        </div>
    @endif
</div>
@endsection
