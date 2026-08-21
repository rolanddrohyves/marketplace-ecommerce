@extends('layouts.app')

@section('title', 'Gestion des catégories - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Catalogue</span>
            <h1 class="page-title">Gestion des catégories</h1>
            <p class="page-subtitle">Structurez votre assortiment et la navigation marketplace.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.categories.create') }}" class="btn-brand"><i class="fas fa-plus"></i> Nouvelle catégorie</a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="table-shell">
        @if(isset($categories) && $categories->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Parent</th>
                        <th>Statut</th>
                        <th>Produits</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-black text-slate-900" style="background: {{ $category->color ?? '#e8f0ee' }};">{{ strtoupper(substr($category->name, 0, 1)) }}</span>
                                    <span class="font-semibold text-slate-900">{{ $category->name }}</span>
                                </div>
                            </td>
                            <td class="text-slate-600">{{ $category->parent->name ?? 'Aucun' }}</td>
                            <td><span class="status-pill {{ $category->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $category->is_active ? 'Actif' : 'Inactif' }}</span></td>
                            <td class="text-slate-600">{{ $category->products_count ?? 0 }}</td>
                            <td>
                                <div class="admin-table-actions">
                                    <a href="{{ route('admin.categories.show', $category) }}" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.categories.edit', $category) }}" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Supprimer"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-slate-200 px-5 py-4">{{ $categories->links() }}</div>
        @else
            <div class="empty-state">
                <i class="fas fa-tags text-4xl mb-4 text-slate-300"></i>
                <p class="text-lg font-semibold text-slate-700">Aucune catégorie trouvée</p>
            </div>
        @endif
    </div>
</div>
@endsection
