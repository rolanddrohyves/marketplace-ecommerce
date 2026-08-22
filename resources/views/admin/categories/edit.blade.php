@extends('layouts.app')

@section('title', 'Modifier catégorie - ' . config('app.name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Catalogue</span>
            <h1 class="page-title">Modifier la catégorie</h1>
            <p class="page-subtitle">Mettez à jour la structure de votre catalogue.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.categories.show', $category) }}" class="btn-secondary"><i class="fas fa-eye"></i> Voir</a>
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div><label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nom de la catégorie <span class="text-red-500">*</span></label><input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="w-full" required></div>
                <div><label for="parent_id" class="mb-2 block text-sm font-semibold text-slate-700">Catégorie parente</label><select name="parent_id" id="parent_id" class="w-full"><option value="">Aucune</option>@foreach($parents ?? [] as $parent)<option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>@endforeach</select></div>
                <div class="md:col-span-2"><label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Description</label><textarea name="description" id="description" rows="3" class="w-full">{{ old('description', $category->description) }}</textarea></div>
                <div><label for="color" class="mb-2 block text-sm font-semibold text-slate-700">Couleur</label><input type="text" name="color" id="color" value="{{ old('color', $category->color) }}" class="w-full"></div>
                <div><label for="icon" class="mb-2 block text-sm font-semibold text-slate-700">Icône Font Awesome</label><input type="text" name="icon" id="icon" value="{{ old('icon', $category->icon ?: 'fas fa-box') }}" class="w-full" placeholder="ex: fas fa-mobile-alt"></div>
                <div class="md:col-span-2 flex flex-wrap gap-6"><label class="inline-flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}> Actif</label><label class="inline-flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $category->is_featured) ? 'checked' : '' }}> En vedette</label></div>
            </div>
            <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('admin.categories.show', $category) }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-brand"><i class="fas fa-save"></i> Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
