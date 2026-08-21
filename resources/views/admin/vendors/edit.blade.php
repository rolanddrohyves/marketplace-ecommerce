@extends('layouts.app')

@section('title', 'Modifier vendeur - ' . config('app.name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Vendeurs</span>
            <h1 class="page-title">Modifier le vendeur</h1>
            <p class="page-subtitle">Mettez à jour les informations du partenaire.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.vendors.show', $vendor) }}" class="btn-secondary"><i class="fas fa-eye"></i> Voir</a>
            <a href="{{ route('admin.vendors.index') }}" class="btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.vendors.update', $vendor) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div><label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nom du vendeur <span class="text-red-500">*</span></label><input type="text" name="name" id="name" value="{{ old('name', $vendor->name) }}" class="w-full" required></div>
                <div><label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email <span class="text-red-500">*</span></label><input type="email" name="email" id="email" value="{{ old('email', $vendor->email) }}" class="w-full" required></div>
                <div><label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">Téléphone</label><input type="text" name="phone" id="phone" value="{{ old('phone', $vendor->phone) }}" class="w-full"></div>
                <div><label for="city" class="mb-2 block text-sm font-semibold text-slate-700">Ville</label><input type="text" name="city" id="city" value="{{ old('city', $vendor->city) }}" class="w-full"></div>
                <div class="md:col-span-2"><label for="address" class="mb-2 block text-sm font-semibold text-slate-700">Adresse</label><textarea name="address" id="address" rows="2" class="w-full">{{ old('address', $vendor->address) }}</textarea></div>
                <div class="md:col-span-2"><label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Description</label><textarea name="description" id="description" rows="3" class="w-full">{{ old('description', $vendor->description) }}</textarea></div>
                <div><label for="commission_rate" class="mb-2 block text-sm font-semibold text-slate-700">Taux de commission (%)</label><input type="number" name="commission_rate" id="commission_rate" value="{{ old('commission_rate', $vendor->commission_rate) }}" step="0.01" min="0" max="100" class="w-full"></div>
                <div class="flex flex-wrap items-center gap-6"><label class="inline-flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $vendor->is_active) ? 'checked' : '' }}> Actif</label><label class="inline-flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="is_verified" value="1" {{ old('is_verified', $vendor->is_verified) ? 'checked' : '' }}> Vérifié</label></div>
            </div>
            <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('admin.vendors.show', $vendor) }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-brand"><i class="fas fa-save"></i> Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
