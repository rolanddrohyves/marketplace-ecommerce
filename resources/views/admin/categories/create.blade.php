@extends('layouts.app')

@section('title', 'Nouvelle catégorie - ' . config('app.name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Catalogue</span>
            <h1 class="page-title">Nouvelle catégorie</h1>
            <p class="page-subtitle">Créez une nouvelle structure de navigation pour la boutique.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nom de la catégorie <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full" required>
                    @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="parent_id" class="mb-2 block text-sm font-semibold text-slate-700">Catégorie parente</label>
                    <select name="parent_id" id="parent_id" class="w-full">
                        <option value="">Aucune (principale)</option>
                        @foreach($parents ?? [] as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                        @endforeach
                    </select>
                    @error('parent_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Description</label>
                    <textarea name="description" id="description" rows="3" class="w-full">{{ old('description') }}</textarea>
                    @error('description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="color" class="mb-2 block text-sm font-semibold text-slate-700">Couleur</label>
                    <input type="text" name="color" id="color" value="{{ old('color', 'bg-gray-100') }}" class="w-full" placeholder="ex: bg-blue-100">
                    @error('color')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="icon" class="mb-2 block text-sm font-semibold text-slate-700">Icône Font Awesome</label>
                    <input type="text" name="icon" id="icon" value="{{ old('icon', 'fas fa-box') }}" class="w-full" placeholder="ex: fas fa-mobile-alt">
                    @error('icon')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2 flex flex-wrap gap-6">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="is_active" value="1" checked> Actif</label>
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="is_featured" value="1"> En vedette</label>
                </div>
            </div>
            <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-brand"><i class="fas fa-save"></i> Créer la catégorie</button>
            </div>
        </form>
    </div>
</div>
@endsection
