@extends('layouts.app')

@section('title', 'Nouvel utilisateur - ' . config('app.name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Access</span>
            <h1 class="page-title">Nouvel utilisateur</h1>
            <p class="page-subtitle">Créez un compte avec le bon niveau d’accès.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.users.index') }}" class="btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nom complet <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full" required>
                    @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full" required>
                    @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Mot de passe <span class="text-red-500">*</span></label>
                    <input type="password" name="password" id="password" class="w-full" required>
                    @error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Confirmer le mot de passe <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="w-full" required>
                </div>
                <div>
                    <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">Rôle <span class="text-red-500">*</span></label>
                    <select name="role" id="role" class="w-full" required>
                        <option value="">Sélectionner un rôle</option>
                        @foreach($roles ?? [] as $role)
                            <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                    @error('role')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">Statut</label>
                    <select name="status" id="status" class="w-full">
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspendu</option>
                    </select>
                    @error('status')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2 rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-700">
                    <div class="flex items-start gap-3"><i class="fas fa-info-circle mt-0.5"></i><p><strong>Information :</strong> Si le rôle est “vendor”, un vendeur peut être automatiquement créé ou associé à un compte existant.</p></div>
                </div>
                <div class="md:col-span-2">
                    <label for="vendor_id" class="mb-2 block text-sm font-semibold text-slate-700">Vendeur associé (optionnel)</label>
                    <select name="vendor_id" id="vendor_id" class="w-full">
                        <option value="">Aucun</option>
                        @foreach($vendors ?? [] as $vendor)
                            <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }} ({{ $vendor->email }})</option>
                        @endforeach
                    </select>
                    @error('vendor_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-brand"><i class="fas fa-save"></i> Créer l’utilisateur</button>
            </div>
        </form>
    </div>
</div>
@endsection
