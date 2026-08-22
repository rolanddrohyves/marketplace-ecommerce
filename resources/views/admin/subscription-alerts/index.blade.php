@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', 'Historique des alertes d’abonnement - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="section-kicker">Super-admin</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Historique des alertes d’abonnement</h1>
            <p class="mt-2 text-slate-500">Suivi des notifications envoyées aux vendeurs et à l’administration.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:border-slate-300">
            <i class="fas fa-arrow-left"></i>
            Retour au dashboard
        </a>
    </header>

    <nav class="marketplace-subnav mb-6" aria-label="Navigation historique des alertes">
        <a href="{{ route('admin.dashboard') }}" class="marketplace-subnav-link"><i class="fas fa-gauge-high"></i> Dashboard</a>
        <a href="{{ route('admin.vendors.index') }}" class="marketplace-subnav-link"><i class="fas fa-store"></i> Vendeurs</a>
        <a href="{{ route('admin.subscription-alerts.index') }}" class="marketplace-subnav-link active"><i class="fas fa-bell"></i> Alertes</a>
    </nav>

    <div class="surface p-5 sm:p-6">
        <form method="GET" class="mb-6 grid gap-3 md:grid-cols-4">
            <div>
                <label class="mb-2 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Type</label>
                <select name="stage" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 focus:border-[#f59e0b] focus:bg-white focus:outline-none">
                    <option value="">Tous</option>
                    <option value="warning" {{ request('stage') === 'warning' ? 'selected' : '' }}>Alerte</option>
                    <option value="expired" {{ request('stage') === 'expired' ? 'selected' : '' }}>Expiré</option>
                    <option value="renewed" {{ request('stage') === 'renewed' ? 'selected' : '' }}>Renouvelé</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Destinataire</label>
                <select name="recipient_type" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 focus:border-[#f59e0b] focus:bg-white focus:outline-none">
                    <option value="">Tous</option>
                    <option value="vendor" {{ request('recipient_type') === 'vendor' ? 'selected' : '' }}>Vendeur</option>
                    <option value="admin" {{ request('recipient_type') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="md:col-span-2 flex items-end gap-3">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#f59e0b] px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-orange-200 hover:bg-[#e48a00]">
                    <i class="fas fa-filter mr-2"></i>
                    Filtrer
                </button>
                <a href="{{ route('admin.subscription-alerts.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:border-slate-300">
                    Réinitialiser
                </a>
            </div>
        </form>

        @if($alerts->count() > 0)
            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Boutique</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Destinataire</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Titre</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach($alerts as $alert)
                            <tr class="align-top">
                                <td class="px-4 py-3 text-sm text-slate-600">{{ $alert->sent_at ? $alert->sent_at->format('d/m/Y H:i') : '—' }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $alert->vendor?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-sm text-slate-600">
                                    @if($alert->recipient_type === 'admin')
                                        <span class="inline-flex items-center rounded-full bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700">Admin</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Vendeur</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-600">
                                    @php
                                        $stageClass = 'bg-slate-100 text-slate-700';
                                        if ($alert->stage === 'expired') { $stageClass = 'bg-rose-100 text-rose-700'; }
                                        elseif ($alert->stage === 'renewed') { $stageClass = 'bg-emerald-100 text-emerald-700'; }
                                        elseif ($alert->stage === 'warning') { $stageClass = 'bg-amber-100 text-amber-700'; }
                                    @endphp
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $stageClass }}">
                                        {{ $alert->stage === 'warning' ? 'Alerte' : ($alert->stage === 'expired' ? 'Expiré' : 'Renouvelé') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-700">
                                    <div class="font-semibold text-slate-900">{{ $alert->title }}</div>
                                    <div class="mt-1 text-xs text-slate-500">{{ Str::limit($alert->message, 120) }}</div>
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-600">
                                    @php
                                        $statusClass = 'bg-slate-100 text-slate-700';
                                        if ($alert->status === 'read') { $statusClass = 'bg-emerald-100 text-emerald-700'; }
                                        elseif ($alert->status === 'sent') { $statusClass = 'bg-amber-100 text-amber-700'; }
                                    @endphp
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ $alert->status === 'read' ? 'Lue' : 'Envoyée' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $alerts->links() }}</div>
        @else
            <div class="empty-state">
                <i class="fas fa-bell text-4xl text-slate-300"></i>
                <p class="mt-4 text-lg font-semibold text-slate-700">Aucune alerte d’abonnement enregistrée</p>
            </div>
        @endif
    </div>
</div>
@endsection
