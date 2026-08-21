<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <style>[x-cloak] { display: none !important; }</style>
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-body font-sans antialiased">
    <div class="site-shell flex flex-col">
        {{-- Navigation --}}
        @include('layouts.navigation')
        
        {{-- Messages Flash --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
                 class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="flash-alert bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 px-4 py-3">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-emerald-500 mr-3 text-lg"></i>
                        <span>{{ session('success') }}</span>
                        <button @click="show = false" class="ml-auto text-emerald-700 hover:text-emerald-900">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
                 class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="flash-alert bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 mr-3 text-lg"></i>
                        <span>{{ session('error') }}</span>
                        <button @click="show = false" class="ml-auto text-red-700 hover:text-red-900">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        @if(session('warning'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
                 class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="flash-alert bg-amber-50 border-l-4 border-amber-500 text-amber-700 px-4 py-3">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-amber-500 mr-3 text-lg"></i>
                        <span>{{ session('warning') }}</span>
                        <button @click="show = false" class="ml-auto text-amber-700 hover:text-amber-900">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        {{-- Contenu principal --}}
        <main class="layout-main flex-1">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="modern-footer mt-auto text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-12">
                <div class="modern-footer-grid">
                    <div>
                        <div class="modern-footer-brand">
                            <span class="modern-footer-logo">
                                <i class="fas fa-store"></i>
                            </span>
                            <div>
                                <p class="modern-footer-title">{{ config('app.name') }}</p>
                                <span class="modern-footer-subtitle">Marketplace premium</span>
                            </div>
                        </div>
                        <p class="modern-footer-copy">
                            Boutique en ligne moderne pour acheter rapidement, payer en toute sécurité et profiter d’une expérience premium sur toute la plateforme.
                        </p>
                    </div>

                    <div>
                        <p class="modern-footer-heading">Navigation</p>
                        <ul class="modern-footer-links">
                            <li><a href="{{ route('home') }}">Accueil</a></li>
                            <li><a href="{{ route('search') }}">Catalogue</a></li>
                            <li><a href="{{ route('home') }}#categories">Catégories</a></li>
                            <li><a href="{{ route('register') }}">Créer un compte</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="modern-footer-heading">Service client</p>
                        <ul class="modern-footer-links">
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                            <li><a href="{{ route('faq') }}">Livraison</a></li>
                            <li><a href="{{ route('faq') }}">Retours</a></li>
                            <li><a href="{{ route('faq') }}">FAQ</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="modern-footer-heading">Contact</p>
                        <ul class="modern-footer-links">
                            <li><a href="mailto:rolanddroh@gmail.com"><i class="fas fa-envelope mr-2"></i>rolanddroh@gmail.com</a></li>
                            <li><a href="tel:+2250584109757"><i class="fas fa-phone mr-2"></i>+225 05 84 10 97 57</a></li>
                            <li><span><i class="fas fa-location-dot mr-2"></i>Abidjan, Côte d’Ivoire</span></li>
                        </ul>
                    </div>
                </div>

                <div class="modern-footer-bottom">
                    <p>
                        &copy; {{ date('Y') }} {{ config('app.name') }} - Tous droits réservés
                    </p>
                    <div class="modern-footer-social">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="X"><i class="fab fa-x-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    {{-- Scripts supplémentaires --}}
    @stack('scripts')
</body>
</html>