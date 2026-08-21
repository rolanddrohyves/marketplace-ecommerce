@extends('layouts.app')

@section('title', 'Détails catégorie - ' . config('app.name'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Catalogue</span>
            <h1 class="page-title">{{ $category->name }}</h1>
            <p class="page-subtitle">Détails de la catégorie et ses performances.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn-brand"><i class="fas fa-edit"></i> Modifier</a>
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="form-card">
            <h3 class="mb-4 text-lg font-black text-slate-900">Informations</h3>
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Nom</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $category->name }}</dd></div>
                <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Catégorie parente</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $category->parent->name ?? 'Aucune' }}</dd></div>
                <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Statut</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $category->is_active ? 'Actif' : 'Inactif' }}</dd></div>
                <div class="rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Produits</dt><dd class="mt-2 text-sm font-semibold text-slate-900">{{ $category->products_count ?? 0 }}</dd></div>
                <div class="md:col-span-2 rounded-2xl bg-slate-50 p-4"><dt class="text-xs uppercase tracking-[0.08em] text-slate-500">Description</dt><dd class="mt-2 text-sm text-slate-700">{{ $category->description ?? 'Aucune description' }}</dd></div>
            </dl>
        </div>
        <div class="space-y-6">
            <div class="metric-card"><div class="metric-label">Vision</div><div class="metric-value">{{ $category->products_count ?? 0 }}</div><div class="metric-meta">Produits associés</div></div>
            <div class="form-card"><h3 class="mb-4 text-lg font-black text-slate-900">Actions</h3><div class="space-y-3"><a href="{{ route('admin.categories.edit', $category) }}" class="btn-brand w-full"><i class="fas fa-edit"></i> Modifier la catégorie</a></div></div>
        </div>
    </div>
</div>
@endsection
