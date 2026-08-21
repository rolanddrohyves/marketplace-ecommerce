@extends('layouts.app')

@section('title', $product->name . ' - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
    <a href="{{ url()->previous() ?? route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-[var(--brand)] hover:text-[var(--brand-dark)]">
        <i class="fas fa-arrow-left"></i> Retour
    </a>

    <div class="mt-6 grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-start">
        <div class="space-y-4">
            <div class="surface overflow-hidden p-4 sm:p-6">
                <div class="flex aspect-[1.05] items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-50 via-white to-amber-50">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                    @else
                        <i class="fas fa-box text-7xl text-slate-300"></i>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="space-y-3">
                <p class="section-kicker premium-detail-kicker">{{ $product->category->name ?? 'Produit' }}</p>
                <h1 class="premium-detail-title">{{ $product->name }}</h1>
                <div class="flex items-center gap-3 text-sm text-slate-500">
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-2.5 py-1 font-medium text-emerald-700">
                        <i class="fas fa-shield-check"></i> Vendeur vérifié
                    </span>
                    <span class="premium-detail-seller">Vendu par {{ $product->vendor->name ?? 'Vendeur' }}</span>
                </div>
            </div>

            <div class="flex flex-wrap items-end gap-3">
                <span class="premium-detail-price">{{ number_format($product->price, 0) }} CFA</span>
                @if($product->compare_price)
                    <span class="premium-detail-strike">{{ number_format($product->compare_price, 0) }} CFA</span>
                    <span class="premium-detail-badge">
                        -{{ round((($product->compare_price - $product->price) / $product->compare_price) * 100) }}%
                    </span>
                @endif
            </div>

            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4 text-sm text-emerald-900">
                <div class="flex items-center gap-2 font-semibold">
                    <i class="fas fa-truck-fast"></i>
                    Livraison rapide partout en Côte d’Ivoire
                </div>
                <p class="mt-1 text-emerald-800/80">Paiement sécurisé, suivi en temps réel, et support réactif.</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <form method="POST" action="{{ route('cart.add') }}" class="flex w-full flex-col gap-3 sm:flex-row sm:items-center">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <label for="quantity" class="sr-only">Quantité</label>
                    <input id="quantity" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-24 rounded-xl border-slate-200 px-3 py-3 text-center font-semibold">
                    <button type="submit" class="btn-brand flex-1 px-6 py-3 text-base">
                        <i class="fas fa-shopping-bag"></i> Ajouter au panier
                    </button>
                </form>
            </div>

            <div class="flex items-center gap-3 text-sm">
                <span class="inline-flex items-center gap-2 {{ $product->stock > 0 ? 'text-emerald-700' : 'text-red-600' }} font-medium">
                    <i class="fas {{ $product->stock > 0 ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                    {{ $product->stock > 0 ? $product->stock . ' articles disponibles' : 'Rupture de stock' }}
                </span>
            </div>

            @if($product->short_description)
                <p class="text-lg leading-8 text-slate-600">{{ $product->short_description }}</p>
            @endif

            @if($product->description)
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <h2 class="text-lg font-bold text-slate-900">Description</h2>
                    <div class="mt-3 whitespace-pre-line leading-7 text-slate-600">{{ $product->description }}</div>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-10 grid gap-4 sm:grid-cols-3">
        <div class="surface p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><i class="fas fa-lock"></i></div>
                <div>
                    <p class="font-semibold text-slate-900">Paiement sécurisé</p>
                    <p class="text-sm text-slate-500">Transactions protégées</p>
                </div>
            </div>
        </div>
        <div class="surface p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700"><i class="fas fa-headset"></i></div>
                <div>
                    <p class="font-semibold text-slate-900">Support rapide</p>
                    <p class="text-sm text-slate-500">Service client réactif</p>
                </div>
            </div>
        </div>
        <div class="surface p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-700"><i class="fas fa-rotate-left"></i></div>
                <div>
                    <p class="font-semibold text-slate-900">Retours faciles</p>
                    <p class="text-sm text-slate-500">Politique claire et simple</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
