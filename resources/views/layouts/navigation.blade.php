<nav x-data="{ mobileOpen: false }" class="premium-nav-shell">
    <div class="premium-nav-inner">
        <div class="premium-brand-wrap">
            <a href="{{ route('home') }}" class="premium-brand">
                <span class="premium-brand-icon"><i class="fas fa-store"></i></span>
                <span class="premium-brand-label">{{ config('app.name') }}</span>
            </a>
        </div>

        <div class="premium-nav-center hidden md:flex">
            @auth
                <a href="{{ route('home') }}" class="premium-nav-item active">
                    <i class="fas fa-house"></i>
                    <span>Accueil</span>
                </a>

                @if(auth()->user()->isSuperAdmin())
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.away="open = false" class="premium-nav-item dropdown-trigger">
                            <i class="fas fa-crown text-yellow-500"></i>
                            <span>Admin</span>
                            <i class="fas fa-chevron-down text-[10px]"></i>
                        </button>
                        <div x-show="open" x-transition class="premium-dropdown-menu">
                            <a href="{{ route('admin.dashboard') }}" class="premium-dropdown-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                            <a href="{{ route('admin.vendors.index') }}" class="premium-dropdown-item"><i class="fas fa-store"></i> Vendeurs</a>
                            <a href="{{ route('admin.users.index') }}" class="premium-dropdown-item"><i class="fas fa-users"></i> Utilisateurs</a>
                            <a href="{{ route('admin.categories.index') }}" class="premium-dropdown-item"><i class="fas fa-tags"></i> Catégories</a>
                            <a href="{{ route('admin.products.index') }}" class="premium-dropdown-item"><i class="fas fa-boxes"></i> Produits</a>
                            <a href="{{ route('admin.orders.index') }}" class="premium-dropdown-item"><i class="fas fa-shopping-cart"></i> Commandes</a>
                            <a href="{{ route('admin.settings') }}" class="premium-dropdown-item"><i class="fas fa-cog"></i> Paramètres</a>
                        </div>
                    </div>
                @endif

                @if(auth()->user()->isVendor())
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.away="open = false" class="premium-nav-item dropdown-trigger">
                            <i class="fas fa-store text-sky-600"></i>
                            <span>Vendeur</span>
                            <i class="fas fa-chevron-down text-[10px]"></i>
                        </button>
                        <div x-show="open" x-transition class="premium-dropdown-menu">
                            <a href="{{ route('vendor.dashboard') }}" class="premium-dropdown-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                            <a href="{{ route('vendor.products.index') }}" class="premium-dropdown-item"><i class="fas fa-box"></i> Produits</a>
                            <a href="{{ route('vendor.orders.index') }}" class="premium-dropdown-item"><i class="fas fa-shopping-cart"></i> Commandes</a>
                            <a href="{{ route('vendor.pos.index') }}" class="premium-dropdown-item"><i class="fas fa-cash-register"></i> POS</a>
                            <a href="{{ route('vendor.customers.index') }}" class="premium-dropdown-item"><i class="fas fa-users"></i> Clients</a>
                            <a href="{{ route('vendor.reports') }}" class="premium-dropdown-item"><i class="fas fa-chart-bar"></i> Rapports</a>
                            <a href="{{ route('vendor.finance') }}" class="premium-dropdown-item"><i class="fas fa-wallet"></i> Finances</a>
                        </div>
                    </div>
                @endif

            @else
                <a href="{{ route('home') }}" class="premium-nav-item active">
                    <i class="fas fa-house"></i>
                    <span>Accueil</span>
                </a>
                <a href="{{ route('login') }}" class="premium-nav-item">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Connexion</span>
                </a>
            @endauth
        </div>

        <div class="premium-actions">
            @auth
                @php
                    $notifications = [];
                    $unreadNotificationsCount = 0;

                    if (\Illuminate\Support\Facades\Schema::hasTable('inbox_entries')) {
                        $notifications = auth()->user()->inboxEntries()->limit(8)->get();
                        $unreadNotificationsCount = auth()->user()->inboxEntries()->where('is_read', false)->count();
                    }
                @endphp

                <a href="{{ route('cart.index') }}" class="premium-icon-button cart-button" aria-label="Panier">
                    <i class="fas fa-cart-shopping"></i>
                    <span id="cart-count" class="premium-badge-count">{{ collect(session('cart', []))->sum('quantity') }}</span>
                </a>

                <div class="relative">
                    <button
                        id="notifications-toggle"
                        type="button"
                        class="premium-icon-button"
                        aria-label="Notifications"
                        aria-expanded="false"
                        data-mark-read-url="{{ route('notifications.read') }}"
                        data-unread-count="{{ $unreadNotificationsCount }}"
                    >
                        <i class="fas fa-bell"></i>
                        <span id="notifications-count" class="{{ $unreadNotificationsCount > 0 ? '' : 'hidden' }} premium-badge-count">{{ $unreadNotificationsCount }}</span>
                    </button>

                    <div id="notifications-panel" class="premium-notification-panel hidden" role="dialog" aria-label="Notifications">
                        <div class="premium-notification-header">
                            <div>
                                <p class="premium-notification-title">Notifications</p>
                                <span class="premium-notification-subtitle">{{ $unreadNotificationsCount }} non lues</span>
                            </div>
                            <button id="notifications-close" type="button" class="premium-notification-close" aria-label="Fermer les notifications">
                                <i class="fas fa-xmark"></i>
                            </button>
                        </div>

                        <div class="premium-notification-list">
                            @forelse($notifications as $notification)
                                <div class="premium-notification-item {{ $notification->is_read ? 'read' : 'unread' }}">
                                    <span class="premium-notification-icon {{ $notification->is_read ? 'read' : 'unread' }}">
                                        <i class="{{ $notification->icon ?: 'fas fa-bell' }}"></i>
                                    </span>
                                    <div class="premium-notification-body">
                                        <p class="premium-notification-item-title">{{ $notification->title }}</p>
                                        <p class="premium-notification-item-message">{{ $notification->message }}</p>
                                        <span class="premium-notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="premium-notification-item read">
                                    <span class="premium-notification-icon read"><i class="fas fa-check-circle"></i></span>
                                    <div class="premium-notification-body">
                                        <p class="premium-notification-item-title">Aucune notification</p>
                                        <p class="premium-notification-item-message">Vous êtes à jour pour le moment.</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" class="premium-user-card">
                        <span class="premium-user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        <span class="premium-user-name">{{ auth()->user()->name }}</span>
                    </button>

                    <div x-show="open" x-transition class="premium-user-menu">
                        <div class="premium-user-menu-header">
                            <p>{{ auth()->user()->name }}</p>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                        <a href="{{ route('profile.show') }}" class="premium-menu-link"><i class="fas fa-user"></i> Profil</a>
                        @if(auth()->user()->isCustomer())
                            <a href="{{ route('customer.wishlist') }}" class="premium-menu-link"><i class="fas fa-heart"></i> Wishlist</a>
                        @endif
                        @if(auth()->user()->isVendor())
                            <a href="{{ route('vendor.dashboard') }}" class="premium-menu-link"><i class="fas fa-tachometer-alt"></i> Dashboard Vendeur</a>
                        @endif
                        @if(auth()->user()->isSuperAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="premium-menu-link"><i class="fas fa-crown text-yellow-500"></i> Dashboard Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="premium-menu-link danger"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="premium-login-btn">Connexion</a>
                <a href="{{ route('register') }}" class="premium-register-btn">S'inscrire</a>
            @endauth

            <button id="mobile-menu-toggle" @click="mobileOpen = !mobileOpen" class="md:hidden premium-mobile-toggle" aria-label="Ouvrir le menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>

    {{-- Menu mobile --}}
    <div id="mobile-menu" x-show="mobileOpen" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="md:hidden bg-white border-t border-gray-200 shadow-lg">
        <div class="px-4 py-2 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                <i class="fas fa-home mr-2"></i> Accueil
            </a>

            @auth
                @if(auth()->user()->isSuperAdmin())
                    <div class="border-t border-gray-100 pt-2 mt-2">
                        <p class="px-3 py-1 text-xs font-semibold text-gray-400 uppercase">Administration</p>
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard Admin
                        </a>
                        <a href="{{ route('admin.vendors.index') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-store mr-2"></i> Vendeurs
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-shopping-cart mr-2"></i> Commandes
                        </a>
                    </div>
                @endif

                @if(auth()->user()->isVendor())
                    <div class="border-t border-gray-100 pt-2 mt-2">
                        <p class="px-3 py-1 text-xs font-semibold text-gray-400 uppercase">Boutique</p>
                        <a href="{{ route('vendor.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard Vendeur
                        </a>
                        <a href="{{ route('vendor.products.index') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-box mr-2"></i> Produits
                        </a>
                        <a href="{{ route('vendor.orders.index') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-shopping-cart mr-2"></i> Commandes
                        </a>
                        <a href="{{ route('vendor.pos.index') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-cash-register mr-2"></i> POS
                        </a>
                        <a href="{{ route('vendor.customers.index') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-users mr-2"></i> Clients
                        </a>
                        <a href="{{ route('vendor.reports') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-chart-bar mr-2"></i> Rapports
                        </a>
                        <a href="{{ route('vendor.finance') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-wallet mr-2"></i> Finances
                        </a>
                    </div>
                @endif

                <div class="border-t border-gray-100 pt-2 mt-2">
                    <a href="{{ route('profile.show') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                        <i class="fas fa-user mr-2"></i> Profil
                    </a>
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('customer.wishlist') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                            <i class="fas fa-heart mr-2"></i> Wishlist
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-3 py-2 rounded-lg hover:bg-red-50 text-red-600">
                            <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                        </button>
                    </form>
                </div>
            @else
                <div class="border-t border-gray-100 pt-2 mt-2">
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 text-gray-700">
                        <i class="fas fa-sign-in-alt mr-2"></i> Connexion
                    </a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg bg-blue-600 text-white text-center">
                        <i class="fas fa-user-plus mr-2"></i> S'inscrire
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>