@extends('layouts.app')

@section('title', 'Modifier utilisateur - ' . config('app.name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Access</span>
            <h1 class="page-title">Modifier l’utilisateur</h1>
            <p class="page-subtitle">Mettez à jour les informations d’accès et le rôle.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.users.show', $user) }}" class="btn-secondary"><i class="fas fa-eye"></i> Voir</a>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nom complet <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full" required>
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full" required>
                </div>
                <div>
                    <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">Rôle</label>
                    <select name="role" id="role" class="w-full">
                        @foreach($roles ?? [] as $role)
                            <option value="{{ $role->name }}" {{ old('role', $user->roles->first()?->name) == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">Statut</label>
                    <select name="status" id="status" class="w-full">
                        <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>Inactif</option>
                        <option value="suspended" {{ old('status', $user->status) == 'suspended' ? 'selected' : '' }}>Suspendu</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('admin.users.show', $user) }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-brand"><i class="fas fa-save"></i> Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
