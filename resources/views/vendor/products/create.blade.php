@extends('layouts.app')

@section('title', 'Nouveau produit - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Catalogue</span>
            <h1 class="page-title">Nouveau produit</h1>
            <p class="page-subtitle">Ajoutez un nouveau produit à votre boutique.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('vendor.products.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('vendor.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nom du produit <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full" required>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="mb-2 block text-sm font-semibold text-slate-700">Catégorie</label>
                    <select name="category_id" id="category_id" class="w-full">
                        <option value="">Aucune catégorie</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="short_description" class="mb-2 block text-sm font-semibold text-slate-700">Description courte</label>
                    <input type="text" name="short_description" id="short_description" value="{{ old('short_description') }}" class="w-full">
                    @error('short_description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Description</label>
                    <textarea name="description" id="description" rows="4" class="w-full">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">Prix (CFA) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" id="price" step="0.01" value="{{ old('price') }}" class="w-full" required>
                    @error('price')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="compare_price" class="mb-2 block text-sm font-semibold text-slate-700">Prix barré (CFA)</label>
                    <input type="number" name="compare_price" id="compare_price" step="0.01" value="{{ old('compare_price') }}" class="w-full">
                    @error('compare_price')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="mb-2 block text-sm font-semibold text-slate-700">Stock <span class="text-red-500">*</span></label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}" class="w-full" required>
                    @error('stock')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="min_stock" class="mb-2 block text-sm font-semibold text-slate-700">Stock minimum</label>
                    <input type="number" name="min_stock" id="min_stock" value="{{ old('min_stock', 0) }}" class="w-full">
                    @error('min_stock')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sku" class="mb-2 block text-sm font-semibold text-slate-700">SKU</label>
                    <input type="text" name="sku" id="sku" value="{{ old('sku') }}" class="w-full">
                    @error('sku')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="weight" class="mb-2 block text-sm font-semibold text-slate-700">Poids (kg)</label>
                    <input type="number" name="weight" id="weight" step="0.01" value="{{ old('weight') }}" class="w-full">
                    @error('weight')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="length" class="mb-2 block text-sm font-semibold text-slate-700">Longueur (cm)</label>
                    <input type="number" name="length" id="length" step="0.01" value="{{ old('length') }}" class="w-full">
                    @error('length')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="width" class="mb-2 block text-sm font-semibold text-slate-700">Largeur (cm)</label>
                    <input type="number" name="width" id="width" step="0.01" value="{{ old('width') }}" class="w-full">
                    @error('width')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="height" class="mb-2 block text-sm font-semibold text-slate-700">Hauteur (cm)</label>
                    <input type="number" name="height" id="height" step="0.01" value="{{ old('height') }}" class="w-full">
                    @error('height')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <label class="inline-flex items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}>
                        Produit actif
                    </label>
                    <label class="inline-flex items-center gap-2 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-700">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                        Mettre en avant
                    </label>
                </div>

                <div class="md:col-span-2">
                    <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">Image principale</label>
                    <input type="file" name="image" id="image" accept="image/*" class="w-full rounded-2xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600">
                    @error('image')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('vendor.products.index') }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-brand">
                    <i class="fas fa-save"></i>
                    Enregistrer le produit
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
