@php
    $currentUser = auth()->user();
    $primaryLinks = [
        ['label' => 'Accueil', 'route' => route('home'), 'icon' => 'fas fa-house'],
        ['label' => 'Boutiques', 'route' => route('vendors.index'), 'icon' => 'fas fa-store'],
        ['label' => 'Produits', 'route' => route('search'), 'icon' => 'fas fa-box-open'],
        ['label' => 'Contact', 'route' => route('contact'), 'icon' => 'fas fa-envelope'],
        ['label' => 'FAQ', 'route' => route('faq'), 'icon' => 'fas fa-circle-question'],
    ];

    if ($currentUser) {
        if ($currentUser->isCustomer()) {
            $primaryLinks[] = ['label' => 'Wishlist', 'route' => route('customer.wishlist'), 'icon' => 'fas fa-heart'];
            $primaryLinks[] = ['label' => 'Mes commandes', 'route' => route('customer.orders'), 'icon' => 'fas fa-box'];
        }

        if ($currentUser->isVendor() || $currentUser->hasVendorAccount()) {
            $primaryLinks[] = ['label' => 'Vendeur', 'route' => route('vendor.dashboard'), 'icon' => 'fas fa-shop'];
        }

        if ($currentUser->isSuperAdmin()) {
            $primaryLinks[] = ['label' => 'Admin', 'route' => route('admin.dashboard'), 'icon' => 'fas fa-crown'];
        }

        $primaryLinks[] = ['label' => 'Mon compte', 'route' => route('profile.show'), 'icon' => 'fas fa-user'];
    }

    $categoryLinks = [
        ['label' => 'Tech', 'route' => route('search', ['q' => 'tech']), 'icon' => 'fas fa-mobile-alt'],
        ['label' => 'Téléphone', 'route' => route('search', ['q' => 'telephone']), 'icon' => 'fas fa-mobile-screen-button'],
        ['label' => 'Électroménager', 'route' => route('search', ['q' => 'electromenager']), 'icon' => 'fas fa-house-laptop'],
        ['label' => 'Maison', 'route' => route('search', ['q' => 'maison']), 'icon' => 'fas fa-couch'],
        ['label' => 'Gaming', 'route' => route('search', ['q' => 'gaming']), 'icon' => 'fas fa-gamepad'],
        ['label' => 'Beauté', 'route' => route('search', ['q' => 'beaute']), 'icon' => 'fas fa-spa'],
    ];
@endphp

<nav x-data="{ mobileOpen: false }" class="border-b border-slate-200 bg-white shadow-sm">
    <div class="bg-[#f5f5f5]">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.12em] text-slate-600">
                <i class="fas fa-store text-[#f59e0b]"></i>
                <span>Vendre sur Marketplace</span>
            </a>

            <div class="hidden items-center gap-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500 md:flex">
                <span>Marketplace</span>
                <span class="text-slate-300">•</span>
                <span>Livraison rapide</span>
                <span class="text-slate-300">•</span>
                <span>Paiement sécurisé</span>
            </div>
        </div>
    </div>

    <div class="bg-white">
        <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-2xl font-black tracking-[-0.08em] text-slate-900 sm:text-3xl">
                <span>Marketplace</span>
                <span class="text-[#f59e0b]">.</span>
            </a>

            <form action="{{ route('search') }}" method="GET" class="hidden flex-1 items-center gap-3 lg:flex">
                <div class="flex w-full items-center gap-3 rounded-full border border-slate-200 bg-slate-50 px-4 py-3 shadow-sm transition focus-within:border-[#f59e0b] focus-within:bg-white">
                    <i class="fas fa-magnifying-glass text-slate-400"></i>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher un produit, une marque..." class="w-full border-0 bg-transparent text-sm text-slate-700 outline-none placeholder:text-slate-400" aria-label="Rechercher" />
                </div>
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-[#f59e0b] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-orange-200 transition hover:bg-[#e48a00]">
                    Rechercher
                </button>
            </form>

            <nav class="hidden items-center gap-1 xl:flex">
                @foreach($primaryLinks as $link)
                    <a href="{{ $link['route'] }}" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900">
                        <i class="{{ $link['icon'] }} text-xs"></i>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="ml-auto flex items-center gap-2">
                @auth
                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                        <i class="fas fa-cart-shopping text-slate-600"></i>
                        <span class="hidden sm:inline">Panier</span>
                        <span class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#f59e0b] px-1 text-[10px] font-bold text-white">
                            {{ collect(session('cart', []))->sum('quantity') }}
                        </span>
                    </a>

                    <a href="{{ route('profile.show') }}" class="hidden rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700 sm:inline-flex sm:items-center sm:gap-2">
                        <i class="fas fa-user"></i>
                        <span>Mon compte</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Connexion</span>
                    </a>
                    <a href="{{ route('register') }}" class="hidden items-center gap-2 rounded-full bg-[#f59e0b] px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-200 transition hover:bg-[#e48a00] sm:inline-flex">
                        <i class="fas fa-user-plus"></i>
                        <span>Inscription</span>
                    </a>
                @endauth

                <button type="button" @click="mobileOpen = !mobileOpen" class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white p-2.5 text-slate-700 xl:hidden" aria-label="Ouvrir le menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="border-t border-slate-200 bg-slate-50/70">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
            @foreach($categoryLinks as $category)
                <a href="{{ $category['route'] }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-orange-200 hover:text-[#f59e0b]">
                    <i class="{{ $category['icon'] }} text-[11px]"></i>
                    <span>{{ $category['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <div id="mobile-menu" x-show="mobileOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="border-t border-slate-200 bg-white xl:hidden">
        <div class="mx-auto max-w-7xl space-y-1 px-4 py-3 sm:px-6 lg:px-8">
            @foreach($primaryLinks as $link)
                <a href="{{ $link['route'] }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900">
                    <i class="{{ $link['icon'] }} w-4 text-center text-slate-500"></i>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach

            @auth
                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50">
                        <i class="fas fa-sign-out-alt w-4 text-center"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
