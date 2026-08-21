@extends('layouts.app')

@section('title', 'Ajouter un client - ' . config('app.name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Clients</span>
            <h1 class="page-title">Ajouter un client</h1>
            <p class="page-subtitle">Enregistrez les informations d’un nouveau client.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('vendor.customers.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('vendor.customers.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="first_name" class="mb-2 block text-sm font-semibold text-slate-700">Prénom <span class="text-red-500">*</span></label>
                    <input id="first_name" name="first_name" value="{{ old('first_name') }}" required class="w-full">
                    @error('first_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="last_name" class="mb-2 block text-sm font-semibold text-slate-700">Nom <span class="text-red-500">*</span></label>
                    <input id="last_name" name="last_name" value="{{ old('last_name') }}" required class="w-full">
                    @error('last_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">E-mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="w-full">
                    @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">Téléphone</label>
                    <input id="phone" name="phone" value="{{ old('phone') }}" class="w-full">
                    @error('phone')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">Adresse</label>
                    <textarea id="address" name="address" rows="2" class="w-full">{{ old('address') }}</textarea>
                </div>
                <div>
                    <label for="city" class="mb-2 block text-sm font-semibold text-slate-700">Ville</label>
                    <input id="city" name="city" value="{{ old('city') }}" class="w-full">
                </div>
                <div>
                    <label for="postal_code" class="mb-2 block text-sm font-semibold text-slate-700">Code postal</label>
                    <input id="postal_code" name="postal_code" value="{{ old('postal_code') }}" class="w-full">
                </div>
                <div>
                    <label for="country" class="mb-2 block text-sm font-semibold text-slate-700">Pays</label>
                    <input id="country" name="country" value="{{ old('country', 'Côte d’Ivoire') }}" class="w-full">
                </div>
                <div class="md:col-span-2">
                    <label for="notes" class="mb-2 block text-sm font-semibold text-slate-700">Notes</label>
                    <textarea id="notes" name="notes" rows="2" class="w-full">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('vendor.customers.index') }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-brand">
                    <i class="fas fa-save"></i>
                    Enregistrer le client
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
