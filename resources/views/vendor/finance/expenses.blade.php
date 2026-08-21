@extends('layouts.app')

@section('title', 'Dépenses - ' . config('app.name'))

@section('content')
<div class="finance-page-shell">
    <div class="finance-page-header">
        <div class="finance-title-wrap">
            <a href="{{ url()->previous() ?: route('vendor.finance') }}" class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
            <span class="section-kicker">Finance</span>
            <h1 class="page-title">Dépenses</h1>
            <p class="page-subtitle">Suivez et organisez vos charges opérationnelles.</p>
        </div>

        <div class="page-actions">
            <button type="button" onclick="document.getElementById('expense-form').classList.toggle('hidden')" class="btn-brand finance-btn-primary">
                <i class="fas fa-plus"></i>
                Nouvelle dépense
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div id="expense-form" class="form-card mb-6 hidden">
        <h2 class="mb-5 text-lg font-bold text-slate-900">Enregistrer une dépense</h2>
        <form method="POST" action="{{ route('vendor.finance.expenses.store') }}" class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Libellé</label>
                <input name="title" required class="w-full">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Montant (CFA)</label>
                <input type="number" name="amount" min="0.01" step="0.01" required class="w-full">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Date</label>
                <input type="date" name="expense_date" value="{{ now()->format('Y-m-d') }}" required class="w-full">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Catégorie</label>
                <select name="expense_category_id" class="w-full">
                    <option value="">Sans catégorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Mode de paiement</label>
                <input name="payment_method" placeholder="Espèces, banque..." class="w-full">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Statut</label>
                <select name="status" class="w-full">
                    <option value="paid">Payée</option>
                    <option value="pending">En attente</option>
                    <option value="cancelled">Annulée</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">Description</label>
                <textarea name="description" rows="2" class="w-full"></textarea>
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button class="btn-brand">Enregistrer</button>
            </div>
        </form>
    </div>

    <div class="finance-filter-panel">
        <form method="GET" class="finance-filter-form">
            <select name="category_id" class="finance-filter-select">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>

            <select name="status" class="finance-filter-select finance-filter-select--active">
                <option value="">Tous les statuts</option>
                <option value="paid" @selected(request('status') === 'paid')>Payées</option>
                <option value="pending" @selected(request('status') === 'pending')>En attente</option>
            </select>

            <button class="finance-filter-btn">Filtrer</button>
        </form>
    </div>

    <div class="finance-table-shell">
        <table>
            <thead>
                <tr>
                    <th>Dépense</th>
                    <th>Catégorie</th>
                    <th>Date</th>
                    <th class="text-right">Montant</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                    <tr>
                        <td>
                            <div class="finance-table-title">{{ $expense->title }}</div>
                            <div class="finance-table-subtitle">{{ $expense->description }}</div>
                        </td>
                        <td class="text-slate-600">{{ $expense->category->name ?? 'Sans catégorie' }}</td>
                        <td class="text-slate-600">{{ $expense->expense_date->format('d/m/Y') }}</td>
                        <td class="text-right font-bold text-red-600">-{{ number_format($expense->amount, 0, ',', ' ') }} CFA</td>
                        <td>
                            <span class="status-pill" style="background: rgba(18,91,82,.06); color: #0f766e; border-color: rgba(18,91,82,.12);">
                                {{ ucfirst($expense->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="finance-empty-state">Aucune dépense enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="finance-pagination">
            {{ $expenses->links() }}
        </div>
    </div>
</div>
@endsection
