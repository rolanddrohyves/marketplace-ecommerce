{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Accueil - ' . config('app.name'))

@section('content')
<div class="bg-[#f5f5f5] text-slate-800">
    <div class="jumia-promo-bar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-center gap-4 text-xs font-semibold uppercase tracking-[0.08em] text-white/90 md:justify-between">
            <span><i class="fas fa-truck-fast mr-2"></i> Livraison partout en Côte d’Ivoire</span>
            <span><i class="fas fa-shield-alt mr-2"></i> Paiement sécurisé</span>
            <span><i class="fas fa-rotate-left mr-2"></i> Retour facile</span>
        </div>
    </div>

    <div class="jumia-hero">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
            <div class="jumia-hero-panel">
                <div class="grid items-center gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                    <div>
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-[#fff5eb] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.12em] text-[#f68b1e] ring-1 ring-[#f68b1e]/20">
                            <i class="fas fa-bolt"></i> Marketplace premium
                        </div>
                        <h1 class="max-w-xl text-4xl font-black leading-[0.94] tracking-[-0.05em] text-slate-900 md:text-5xl lg:text-6xl">
                            Trouvez les meilleures affaires du moment.
                        </h1>
                        <p class="mt-4 max-w-xl text-base text-slate-600 md:text-lg">
                            Smartphones, électroménager, accessoires et gadgets high-tech, livrés chez vous en quelques jours.
                        </p>

                        <form action="{{ route('search') }}" method="GET" class="mt-7 flex max-w-xl flex-col gap-3 sm:flex-row">
                            <label for="home-search" class="sr-only">Rechercher un produit</label>
                            <div class="jumia-search-wrap flex-1">
                                <i class="fas fa-search"></i>
                                <input id="home-search" type="search" name="q" placeholder="Que cherchez-vous aujourd’hui ?" class="jumia-search-input" />
                            </div>
                            <button type="submit" class="jumia-cta-btn">
                                <i class="fas fa-search"></i> Rechercher
                            </button>
                        </form>

                        <div class="mt-6 flex flex-wrap gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="jumia-secondary-btn bg-white text-[#f68b1e] hover:bg-orange-50">
                                    Mon espace
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="jumia-secondary-btn bg-white text-[#f68b1e] hover:bg-orange-50">
                                    Créer un compte
                                </a>
                                <a href="#categories" class="jumia-secondary-btn border border-white/30 bg-transparent text-white hover:bg-white/10">
                                    Explorer
                                </a>
                            @endauth
                        </div>
                    </div>

                    <div class="relative">
                        <div class="jumia-floating-card">
                            <div class="flex items-center justify-between border-b border-orange-100 pb-4">
                                <span class="text-xs font-bold uppercase tracking-[0.12em] text-[#f68b1e]">Sélection du jour</span>
                                <span class="rounded-full bg-orange-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.08em] text-[#f68b1e]">Vérifié</span>
                            </div>

                            <div class="mt-5 flex items-center justify-center rounded-3xl bg-gradient-to-br from-orange-50 via-white to-orange-100 p-6 shadow-inner">
                                <div class="flex h-36 w-36 items-center justify-center rounded-full bg-white text-6xl shadow-lg shadow-orange-200/60">
                                    <i class="fas fa-laptop text-[#f68b1e]"></i>
                                </div>
                            </div>

                            <div class="mt-5 space-y-2">
                                <p class="text-xl font-black text-slate-800">Équipez votre quotidien</p>
                                <p class="text-sm text-slate-500">Téléphones, écrans, accessoires et solutions tech premium.</p>
                            </div>

                            <div class="mt-5 flex items-center justify-between rounded-2xl bg-slate-50 p-3">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">Offre spéciale</p>
                                    <p class="mt-1 text-lg font-black text-slate-800">-30% sur les promos</p>
                                </div>
                                <i class="fas fa-tag text-xl text-[#f68b1e]"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10 pb-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="surface p-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-[#f68b1e]">
                        <i class="fas fa-store"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-800">{{ number_format((int) ($statistics['total_vendors'] ?? 0)) }}</div>
                        <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Vendeurs</div>
                    </div>
                </div>
            </div>
            <div class="surface p-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-[#f68b1e]">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-800">{{ number_format((int) ($statistics['total_products'] ?? 0)) }}</div>
                        <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Produits</div>
                    </div>
                </div>
            </div>
            <div class="surface p-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-[#f68b1e]">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-800">{{ number_format((int) ($statistics['total_customers'] ?? 0)) }}</div>
                        <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Clients</div>
                    </div>
                </div>
            </div>
            <div class="surface p-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-[#f68b1e]">
                        <i class="fas fa-star"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-800">{{ number_format((float) ($statistics['average_rating'] ?? 0), 1) }}★</div>
                        <div class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Note</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="categories" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="mb-7 flex items-center justify-between gap-3">
            <div>
                <p class="section-kicker text-[#f68b1e]">Nos catégories</p>
                <h2 class="mt-1 text-3xl font-black tracking-[-0.04em] text-slate-900">Achetez par catégorie</h2>
            </div>
            <a href="{{ route('search') }}" class="text-sm font-bold text-[#f68b1e] hover:text-[#d76d07]">Voir tout</a>
        </div>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @forelse($categories as $category)
                <a href="{{ route('category', $category->slug) }}" class="jumia-category group">
                    <div class="jumia-category-icon {{ $category->color ?? 'bg-orange-50 text-[#f68b1e]' }}">
                        <i class="{{ $category->icon ?? 'fas fa-box' }}"></i>
                    </div>
                    <span>{{ $category->name }}</span>
                </a>
            @empty
                <p class="text-gray-500 col-span-full text-center">Aucune catégorie disponible</p>
            @endforelse
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14">
        <div class="jumia-banner">
            <div class="flex flex-col items-start justify-between gap-5 lg:flex-row lg:items-center">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#f68b1e]">Promos du mois</p>
                    <h2 class="mt-2 text-3xl font-black tracking-[-0.04em] text-slate-900">Jusqu’à -50% sur les meilleures promos tech</h2>
                </div>
                <a href="{{ route('search') }}" class="jumia-cta-btn inline-flex">Découvrir les offres</a>
            </div>
        </div>
    </div>

    <div class="bg-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-7 flex items-center justify-between gap-3">
                <div>
                    <p class="section-kicker text-[#f68b1e]">À l’affiche</p>
                    <h2 class="mt-1 text-3xl font-black tracking-[-0.04em] text-slate-900">Produits en vedette</h2>
                </div>
                <a href="{{ route('search') }}" class="text-sm font-bold text-[#f68b1e] hover:text-[#d76d07]">Voir tout</a>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse($featuredProducts as $product)
                    @php
                        $discountPercent = $product->discount_percentage ?? 0;
                    @endphp
                    <div class="jumia-product-card" onclick="window.location='{{ route('product', $product->slug) }}'" role="link" tabindex="0" onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location='{{ route('product', $product->slug) }}'; }">
                        <div class="jumia-product-media">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <i class="fas fa-box-open text-3xl text-slate-400"></i>
                            @endif
                            @if($product->compare_price > 0 && $discountPercent > 0)
                                <span class="jumia-badge">-{{ $discountPercent }}%</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="jumia-card-vendor">{{ $product->vendor->name ?? 'Vendeur' }}</p>
                            <h3 class="jumia-card-title">{{ $product->name }}</h3>
                            <div class="jumia-card-meta">
                                <span class="inline-flex items-center gap-1 text-amber-400"><i class="fas fa-star text-[11px]"></i> {{ number_format($product->rating, 1) }}</span>
                                <span>{{ $product->sales_count ?? 0 }} vendus</span>
                            </div>
                            <div class="mt-4 flex items-end justify-between gap-2">
                                <div>
                                    <div class="jumia-card-price">{{ number_format($product->price, 0) }}<span class="ml-1 text-[10px] font-medium uppercase text-slate-500">CFA</span></div>
                                    @if($product->compare_price && $product->compare_price > $product->price)
                                        <div class="jumia-card-strike">{{ number_format($product->compare_price, 0) }} CFA</div>
                                    @endif
                                </div>
                                @if($product->stock > 0)
                                    <button type="button" onclick="event.stopPropagation(); addHomeProductToCart(this, {{ $product->id }});" class="jumia-mini-btn bg-[#fff7ed] text-[#f68b1e] border-[#fed7aa]">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                @else
                                    <span class="text-xs font-bold uppercase tracking-[0.08em] text-red-500">Rupture</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 col-span-full text-center">Aucun produit en vedette</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="mb-7 flex items-center justify-between gap-3">
            <div>
                <p class="section-kicker text-[#f68b1e]">Populaire</p>
                <h2 class="mt-1 text-3xl font-black tracking-[-0.04em] text-slate-900">Les plus achetés</h2>
            </div>
            <a href="{{ route('search') }}" class="text-sm font-bold text-[#f68b1e] hover:text-[#d76d07]">Voir plus</a>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($popularProducts as $product)
                @php
                    $discountPercent = $product->discount_percentage ?? 0;
                @endphp
                <div class="jumia-product-card" onclick="window.location='{{ route('product', $product->slug) }}'" role="link" tabindex="0" onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location='{{ route('product', $product->slug) }}'; }">
                    <div class="jumia-product-media">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <i class="fas fa-box-open text-3xl text-slate-400"></i>
                        @endif
                        @if($product->compare_price > 0 && $discountPercent > 0)
                            <span class="jumia-badge subtle">-{{ $discountPercent }}%</span>
                        @else
                            <span class="jumia-badge subtle">Top vente</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <p class="jumia-card-vendor">{{ $product->vendor->name ?? 'Vendeur' }}</p>
                        <h3 class="jumia-card-title">{{ $product->name }}</h3>
                        <div class="jumia-card-meta">
                            <span class="inline-flex items-center gap-1 text-amber-400"><i class="fas fa-star text-[11px]"></i> {{ number_format($product->rating, 1) }}</span>
                            <span>{{ $product->sales_count }} vendus</span>
                        </div>
                        <div class="mt-4 flex items-end justify-between gap-2">
                            <div>
                                <div class="jumia-card-price">{{ number_format($product->price, 0) }}<span class="ml-1 text-[10px] font-medium uppercase text-slate-500">CFA</span></div>
                                @if($product->compare_price && $product->compare_price > $product->price)
                                    <div class="jumia-card-strike">{{ number_format($product->compare_price, 0) }} CFA</div>
                                @endif
                            </div>
                            @if($product->stock > 0)
                                <button type="button" onclick="event.stopPropagation(); addHomeProductToCart(this, {{ $product->id }});" class="jumia-mini-btn bg-[#fff7ed] text-[#f68b1e] border-[#fed7aa]">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            @else
                                <span class="text-xs font-bold uppercase tracking-[0.08em] text-red-500">Rupture</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-full text-center">Aucun produit populaire</p>
            @endforelse
        </div>
    </div>

    <div class="bg-[#fffaf3] py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8 text-center">
                <p class="section-kicker text-[#f68b1e]">Pourquoi nous</p>
                <h2 class="mt-2 text-3xl font-black tracking-[-0.04em] text-slate-900">Une marketplace pensée pour un achat simple</h2>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                <div class="jumia-feature-card">
                    <div class="jumia-feature-icon bg-orange-100 text-[#f68b1e]"><i class="fas fa-truck-fast"></i></div>
                    <h3>Livraison rapide</h3>
                    <p>Recevez vos achats en quelques jours, selon votre localisation.</p>
                </div>
                <div class="jumia-feature-card">
                    <div class="jumia-feature-icon bg-emerald-100 text-emerald-600"><i class="fas fa-shield-alt"></i></div>
                    <h3>Paiement sécurisé</h3>
                    <p>Des options de paiement fiables et adaptées à chaque client.</p>
                </div>
                <div class="jumia-feature-card">
                    <div class="jumia-feature-icon bg-sky-100 text-sky-600"><i class="fas fa-store"></i></div>
                    <h3>Vendeurs vérifiés</h3>
                    <p>Une sélection de marchands fiables et reconnus pour leur service.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-14 sm:px-6 lg:px-8">
        <div class="jumia-cta-panel">
            <div class="flex flex-col items-center text-center lg:items-start lg:text-left">
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#f68b1e]">Commencez maintenant</p>
                <h2 class="mt-2 text-3xl font-black tracking-[-0.04em] text-slate-900">Le meilleur de la tech à portée de clic.</h2>
                <p class="mt-3 max-w-xl text-slate-600">Rejoignez notre communauté et profitez de produits choisis avec soin, de promos régulières et d’une expérience d’achat fluide.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                @auth
                    <a href="{{ route('dashboard') }}" class="jumia-cta-btn">Accéder à mon espace</a>
                @else
                    <a href="{{ route('register') }}" class="jumia-cta-btn">Créer un compte</a>
                    <a href="{{ route('login') }}" class="jumia-secondary-btn border border-[#f68b1e]/30 bg-white text-[#f68b1e] hover:bg-orange-50">Se connecter</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function addHomeProductToCart(button, productId) {
        const originalLabel = button.innerHTML;
        button.disabled = true;
        button.textContent = 'Ajout...';

        fetch('{{ route('cart.add') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        })
        .then(response => response.json().then(data => ({ ok: response.ok, data })))
        .then(({ ok, data }) => {
            if (!ok || !data.success) {
                throw new Error(data.message || 'Impossible d’ajouter ce produit.');
            }

            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                cartCount.textContent = data.count;
                cartCount.classList.remove('hidden');
            }

            button.textContent = 'Ajouté';
            button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            button.classList.add('bg-green-600', 'hover:bg-green-700');
            setTimeout(() => {
                button.innerHTML = originalLabel;
                button.classList.remove('bg-green-600', 'hover:bg-green-700');
                button.classList.add('bg-blue-600', 'hover:bg-blue-700');
                button.disabled = false;
            }, 1500);
        })
        .catch(error => {
            alert(error.message);
            button.innerHTML = originalLabel;
            button.disabled = false;
        });
    }
</script>
@endpush