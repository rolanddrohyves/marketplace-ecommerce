@extends('layouts.app')

@section('title', ($query ? 'Recherche : ' . $query : 'Tous les produits') . ' - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
    <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="section-kicker">Catalogue</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">
                {{ $query ? 'Résultats pour « ' . $query . ' »' : 'Tous les produits' }}
            </h1>
            <p class="mt-2 text-slate-500">{{ $products->total() }} produit(s) disponible(s)</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 shadow-sm">
            <i class="fas fa-filter mr-2 text-emerald-700"></i>Livraison rapide • Paiement sécurisé
        </div>
    </div>

    <form method="GET" action="{{ route('search') }}" class="mb-8 flex flex-col gap-3 md:flex-row">
        <input type="search" name="q" value="{{ $query }}" placeholder="Rechercher un produit, une marque..." class="min-w-0 flex-1 rounded-2xl border-slate-200 px-4 py-3.5 text-base shadow-sm">
        <button type="submit" class="btn-brand px-6 py-3.5">
            <i class="fas fa-search"></i> Rechercher
        </button>
    </form>

    @if($products->count())
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($products as $product)
                <article class="product-card group">
                    <a href="{{ route('product', $product->slug) }}" class="block">
                        <div class="product-media">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="flex h-full items-center justify-center text-5xl text-slate-300"><i class="fas fa-box"></i></div>
                            @endif
                        </div>
                        <div class="p-5">
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <span class="rounded-full bg-slate-100 px-2 py-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-600">
                                    {{ $product->category->name ?? 'Produit' }}
                                </span>
                                @if($product->stock > 0)
                                    <span class="text-xs font-medium text-emerald-700">En stock</span>
                                @else
                                    <span class="text-xs font-medium text-red-600">Rupture</span>
                                @endif
                            </div>
                            <p class="premium-card-vendor">{{ $product->vendor->name ?? 'Vendeur' }}</p>
                            <h2 class="premium-card-title">{{ $product->name }}</h2>
                            <div class="premium-card-meta">
                                <span class="inline-flex items-center gap-1 text-amber-400"><i class="fas fa-star text-[11px]"></i> {{ number_format($product->rating ?? 4.8, 1) }}</span>
                                <span>{{ $product->sales_count ?? 0 }} vendus</span>
                            </div>
                            <div class="mt-4 flex items-center justify-between">
                                <p class="premium-card-price">{{ number_format($product->price, 0) }} CFA</p>
                                <span class="text-slate-300 group-hover:text-[var(--brand)]"><i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>

        <div class="mt-8">{{ $products->links() }}</div>
    @else
        <div class="surface p-12 text-center">
            <i class="fas fa-search text-5xl text-slate-300"></i>
            <p class="mt-4 text-lg font-medium text-slate-700">Aucun produit ne correspond à cette recherche.</p>
            <p class="mt-2 text-slate-500">Essayez un autre mot-clé ou explorez nos catégories.</p>
        </div>
    @endif
</div>
@endsection
