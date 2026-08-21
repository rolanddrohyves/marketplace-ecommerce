@extends('layouts.app')

@section('title', 'Détails utilisateur - ' . config('app.name'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Access</span>
            <h1 class="page-title">{{ $user->name }}</h1>
            <p class="page-subtitle">Profil utilisateur et permissions d’accès.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn-brand"><i class="fas fa-edit"></i> Modifier</a>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1.3fr_0.7fr]">
        <div class="space-y-6">
            <div class="form-card">
                <h3 class="mb-4 text-lg font-black text-slate-900">Informations</h3>
                <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Nom</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $user->name }}</dd></div>
                    <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Email</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $user->email }}</dd></div>
                    <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Rôle</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $user->roles->pluck('name')->join(', ') ?: 'Aucun' }}</dd></div>
                    <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs font-bold uppercase tracking-[0.08em] text-slate-500">Statut</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ ucfirst($user->status ?? 'active') }}</dd></div>
                </dl>
            </div>
        </div>
        <div class="space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div class="metric-card"><div class="metric-label">ID</div><div class="metric-value">#{{ $user->id }}</div><div class="metric-meta">Compte</div></div>
                <div class="metric-card"><div class="metric-label">Créé</div><div class="metric-value">{{ $user->created_at ? $user->created_at->format('d/m') : '-' }}</div><div class="metric-meta">Depuis</div></div>
            </div>
            <div class="form-card">
                <h3 class="mb-4 text-lg font-black text-slate-900">Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-brand w-full"><i class="fas fa-edit"></i> Modifier le compte</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
