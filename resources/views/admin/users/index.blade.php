@extends('layouts.app')

@section('title', 'Gestion des utilisateurs - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Access</span>
            <h1 class="page-title">Gestion des utilisateurs</h1>
            <p class="page-subtitle">Contrôle centralisé des comptes, rôles et accès.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.users.create') }}" class="btn-brand"><i class="fas fa-plus"></i> Nouvel utilisateur</a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="export-panel mb-6">
        <div class="export-panel-head">
            <span class="mini-icon"><i class="fas fa-download"></i></span>
            <span>Centre d’export</span>
        </div>
        <div class="export-toolbar">
            <label class="import-btn">
                <i class="fas fa-file-import"></i>
                Importer
                <input type="file" accept=".csv,.xlsx,.xls,.doc,.pdf" aria-label="Importer un fichier">
            </label>
            <a href="{{ route('admin.users.export', array_merge(request()->query(), ['format' => 'word'])) }}" class="export-btn"><i class="fas fa-file-word"></i> Word</a>
            <a href="{{ route('admin.users.export', array_merge(request()->query(), ['format' => 'excel'])) }}" class="export-btn gold"><i class="fas fa-file-excel"></i> Excel</a>
            <a href="{{ route('admin.users.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="export-btn rose"><i class="fas fa-file-pdf"></i> PDF</a>
            <button type="button" onclick="window.print()" class="export-btn primary"><i class="fas fa-print"></i> Imprimer</button>
        </div>
    </div>

    <div class="table-shell">
        @if(isset($users) && $users->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-sky-600 to-indigo-700 text-sm font-black text-white">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $user->name }}</div>
                                        <div class="text-xs text-slate-500">ID: #{{ $user->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-slate-600">{{ $user->email }}</td>
                            <td>
                                @foreach($user->roles as $role)
                                    <span class="status-pill {{ $role->name == 'super-admin' ? 'bg-rose-100 text-rose-700' : ($role->name == 'vendor' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700') }}">
                                        {{ ucfirst($role->name) }}
                                    </span>
                                @endforeach
                            </td>
                            <td>
                                <span class="status-pill {{ $user->status == 'active' ? 'bg-emerald-100 text-emerald-700' : ($user->status == 'inactive' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-table-actions">
                                    <a href="{{ route('admin.users.show', $user) }}" title="Voir"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.users.edit', $user) }}" title="Modifier"><i class="fas fa-edit"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-slate-200 px-5 py-4">{{ $users->links() }}</div>
        @else
            <div class="empty-state">
                <i class="fas fa-users text-4xl mb-4 text-slate-300"></i>
                <p class="text-lg font-semibold text-slate-700">Aucun utilisateur trouvé</p>
            </div>
        @endif
    </div>
</div>
@endsection
