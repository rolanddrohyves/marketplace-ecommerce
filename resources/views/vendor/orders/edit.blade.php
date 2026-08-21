@extends('layouts.app')

@section('title', 'Modifier la commande #' . $order->order_number . ' - ' . config('app.name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
    <div class="page-header">
        <div>
            <span class="section-kicker">Commandes</span>
            <h1 class="page-title">Modifier la commande #{{ $order->order_number }}</h1>
            <p class="page-subtitle">Gérez le statut, la livraison et les notes internes.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('vendor.orders.show', $order) }}" class="btn-secondary">
                <i class="fas fa-eye"></i>
                Voir
            </a>
            <a href="{{ route('vendor.orders.index') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('vendor.orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">Statut de la commande <span class="text-red-500">*</span></label>
                    <select name="status" id="status" class="w-full" required>
                        <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="processing" {{ old('status', $order->status) == 'processing' ? 'selected' : '' }}>En traitement</option>
                        <option value="preparing" {{ old('status', $order->status) == 'preparing' ? 'selected' : '' }}>En préparation</option>
                        <option value="ready" {{ old('status', $order->status) == 'ready' ? 'selected' : '' }}>Prête</option>
                        <option value="shipped" {{ old('status', $order->status) == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                        <option value="delivered" {{ old('status', $order->status) == 'delivered' ? 'selected' : '' }}>Livrée</option>
                        <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                    </select>
                    @error('status')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="tracking_number" class="mb-2 block text-sm font-semibold text-slate-700">Numéro de suivi</label>
                    <input type="text" name="tracking_number" id="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" class="w-full">
                    @error('tracking_number')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="delivery_notes" class="mb-2 block text-sm font-semibold text-slate-700">Notes de livraison</label>
                    <textarea name="delivery_notes" id="delivery_notes" rows="2" class="w-full">{{ old('delivery_notes', $order->delivery_notes) }}</textarea>
                    @error('delivery_notes')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="notes" class="mb-2 block text-sm font-semibold text-slate-700">Notes internes</label>
                    <textarea name="notes" id="notes" rows="2" class="w-full">{{ old('notes', $order->notes) }}</textarea>
                    @error('notes')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 pt-6">
                <a href="{{ route('vendor.orders.index') }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-brand">
                    <i class="fas fa-save"></i>
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
