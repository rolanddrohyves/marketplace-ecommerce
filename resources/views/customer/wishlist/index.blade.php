@extends('layouts.app')

@section('title', 'Wishlist - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="section-kicker">Mes favoris</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Wishlist</h1>
            <p class="mt-2 text-slate-500">Retrouvez les produits que vous aimez.</p>
        </div>
        <a href="{{ route('home') }}" class="btn-brand px-4 py-2.5 text-sm">
            <i class="fas fa-shopping-bag"></i> Continuer mes achats
        </a>
    </div>

    @if($products->count())
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($products as $product)
                <article class="product-card group">
                    <a href="{{ route('product', $product->slug) }}" class="block h-full">
                        <div class="product-media">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="flex h-full items-center justify-center text-5xl text-slate-300"><i class="fas fa-box"></i></div>
                            @endif
                        </div>
                        <div class="p-5">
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
    @else
        <div class="surface p-12 text-center">
            <i class="fas fa-heart text-5xl text-slate-300"></i>
            <p class="mt-4 text-lg font-medium text-slate-700">Votre wishlist est vide pour le moment.</p>
            <p class="mt-2 text-slate-500">Ajoutez des produits à vos favoris pour les retrouver plus tard.</p>
            <a href="{{ route('home') }}" class="btn-brand mt-6 px-5 py-3">
                <i class="fas fa-search"></i> Découvrir les produits
            </a>
        </div>
    @endif
</div>
@endsection
