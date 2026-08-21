@extends('layouts.app')

@section('title', 'Modifier le client - ' . config('app.name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Clients</span>
            <h1 class="page-title">Modifier le client</h1>
            <p class="page-subtitle">Mettez à jour les informations de votre client.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('vendor.customers.show', $customer) }}" class="btn-secondary">
                <i class="fas fa-eye"></i>
                Voir
            </a>
            <a href="{{ route('vendor.customers.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('vendor.customers.update', $customer) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="first_name" class="mb-2 block text-sm font-semibold text-slate-700">Prénom <span class="text-red-500">*</span></label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $customer->first_name) }}" required class="w-full">
                    @error('first_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="last_name" class="mb-2 block text-sm font-semibold text-slate-700">Nom <span class="text-red-500">*</span></label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $customer->last_name) }}" required class="w-full">
                    @error('last_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $customer->email) }}" class="w-full">
                    @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">Téléphone</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $customer->phone) }}" class="w-full">
                    @error('phone')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">Adresse</label>
                    <textarea name="address" id="address" rows="2" class="w-full">{{ old('address', $customer->address) }}</textarea>
                    @error('address')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="city" class="mb-2 block text-sm font-semibold text-slate-700">Ville</label>
                    <input type="text" name="city" id="city" value="{{ old('city', $customer->city) }}" class="w-full">
                    @error('city')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="postal_code" class="mb-2 block text-sm font-semibold text-slate-700">Code Postal</label>
                    <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $customer->postal_code) }}" class="w-full">
                    @error('postal_code')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="country" class="mb-2 block text-sm font-semibold text-slate-700">Pays</label>
                    <input type="text" name="country" id="country" value="{{ old('country', $customer->country) }}" class="w-full">
                    @error('country')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="notes" class="mb-2 block text-sm font-semibold text-slate-700">Notes</label>
                    <textarea name="notes" id="notes" rows="2" class="w-full">{{ old('notes', $customer->notes) }}</textarea>
                    @error('notes')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('vendor.customers.show', $customer) }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-brand">
                    <i class="fas fa-save"></i>
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
