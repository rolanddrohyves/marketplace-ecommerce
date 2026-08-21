@extends('layouts.app')

@section('title', $category->name . ' - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
    <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <a href="{{ route('home') }}#categories" class="inline-flex items-center gap-2 text-sm font-medium text-[var(--brand)] hover:text-[var(--brand-dark)]">
                <i class="fas fa-arrow-left"></i> Toutes les catégories
            </a>
            <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">{{ $category->name }}</h1>
            @if($category->description)
                <p class="mt-2 max-w-2xl text-slate-500">{{ $category->description }}</p>
            @endif
        </div>
        <span class="rounded-full bg-white px-4 py-2 text-sm font-medium text-slate-600 shadow-sm border border-slate-200">
            {{ $products->total() }} produit(s)
        </span>
    </div>

    @if($subcategories->isNotEmpty())
        <div class="mb-8 flex flex-wrap gap-2">
            @foreach($subcategories as $subcategory)
                <a href="{{ route('category', $subcategory->slug) }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-emerald-300 hover:text-[var(--brand)]">
                    {{ $subcategory->name }}
                </a>
            @endforeach
        </div>
    @endif

    @if($products->count())
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($products as $product)
                <article class="product-card group">
                    <a href="{{ route('product', $product->slug) }}" class="block">
                        <div class="product-media">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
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
        <div class="mt-8">{{ $products->links() }}</div>
    @else
        <div class="surface p-12 text-center">
            <i class="fas fa-box-open text-5xl text-slate-300"></i>
            <p class="mt-4 text-lg font-medium text-slate-700">Aucun produit disponible dans cette catégorie.</p>
        </div>
    @endif
</div>
@endsection