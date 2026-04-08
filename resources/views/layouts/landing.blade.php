<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <meta name="description" content="@yield('meta_description', 'CommerceElite - Gestion de stock, ventes, épargne et pilotage pour commerçants béninois. Solution N°1 pour digitaliser votre boutique.')">
    <meta name="theme-color" content="#001233">
    <meta name="robots" content="index, follow">
    <meta name="language" content="fr">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'CommerceElite - Gestion de boutique pour commerçants béninois')">
    <meta property="og:description" content="@yield('meta_description', 'Gérez votre stock, ventes, bénéfices et épargne automatique avec CommerceElite.')">
    <meta property="og:site_name" content="CommerceElite">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'CommerceElite')">
    <meta name="twitter:description" content="@yield('meta_description', 'Solution de gestion pour commerçants béninois')">

    <title>@yield('title', 'CommerceElite - Gestion de boutique complète')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
        @supports (scroll-behavior: smooth) { html { scroll-behavior: smooth; } }
        /* Focus visible pour l'accessibilité */
        :focus-visible { outline: 2px solid #0466C8; outline-offset: 2px; }
    </style>

    @stack('head')
</head>
<body class="bg-slate-50 text-gray-900 antialiased">
<div class="min-h-screen flex flex-col" x-data="{ mobileNav: false }">
    <!-- Navigation Header -->
    <header class="fixed top-0 inset-x-0 z-50 bg-[#001233] shadow-lg" role="banner">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" role="navigation" aria-label="Navigation principale">
            <div class="h-16 flex items-center justify-between">
                <!-- Logo -->
                <a href="{{ route('landing.home') }}" class="text-xl font-extrabold tracking-tight flex items-center gap-1" aria-label="CommerceElite - Accueil">
                    <span class="text-white">Commerce</span>
                    <span style="color:#0466C8">Elite</span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center gap-8 text-sm" role="menubar">
                    @php
                        $navLinks = [
                            ['label' => 'Accueil', 'route' => 'landing.home'],
                            ['label' => 'Fonctionnalités', 'route' => 'landing.features'],
                            ['label' => 'Tarifs', 'route' => 'landing.pricing'],
                            ['label' => 'Centre d\'aide', 'route' => 'landing.help'],
                        ];
                    @endphp

                    @foreach($navLinks as $link)
                        <a href="{{ route($link['route']) }}"
                           class="pb-2 px-1 text-white/70 hover:text-white transition-all duration-200 border-b-2 border-transparent focus:outline-none focus:border-[#0466C8]"
                           :class="window.location.pathname === '{{ route($link['route']) }}' ? 'text-white border-[#0466C8]' : ''"
                           aria-current="{{ request()->routeIs($link['route']) ? 'page' : 'false' }}"
                           role="menuitem">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>

                <!-- Desktop Auth Links -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('login') }}" 
                       class="px-4 py-2 rounded-lg text-sm text-white border border-white/30 hover:bg-white/10 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-white"
                       aria-label="Se connecter">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-semibold text-white bg-[#0466C8] hover:bg-blue-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#0466C8]"
                       aria-label="Commencer gratuitement">
                        Commencer gratuitement
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-white p-2 rounded-lg hover:bg-white/10 transition-colors" 
                        @click="mobileNav = !mobileNav" 
                        :aria-expanded="mobileNav"
                        aria-label="Basculer le menu de navigation mobile"
                        aria-controls="mobile-menu">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Navigation Menu -->
        <div x-show="mobileNav" x-cloak id="mobile-menu" class="md:hidden border-t border-white/10 bg-[#001233] shadow-lg">
            <div class="px-4 py-4 space-y-2 text-sm" role="menu">
                @foreach($navLinks as $link)
                    <a href="{{ route($link['route']) }}" 
                       class="block px-3 py-2 rounded-lg text-white/80 hover:text-white hover:bg-white/10 transition-all duration-200"
                       @click="mobileNav = false"
                       role="menuitem">
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <div class="pt-3 flex gap-2 flex-col">
                    <a href="{{ route('login') }}" class="text-center px-3 py-2 rounded-lg border border-white/30 text-white hover:bg-white/10 transition-all" role="menuitem">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}" class="text-center px-3 py-2 rounded-lg bg-[#0466C8] text-white font-semibold hover:bg-blue-700 transition-all" role="menuitem">
                        Commencer
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="pt-16 flex-1" role="main">
        @if(session('success'))
            <div class="mx-auto max-w-4xl px-4 mt-6" role="alert" aria-live="polite">
                <div class="rounded-xl border px-5 py-3 text-sm font-medium flex items-center gap-3" 
                     style="background:#f0fdf4;border-color:#bbf7d0;color:#1A7A4A">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#001233] text-white mt-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Brand Section -->
            <div>
                <h3 class="text-lg font-extrabold"><span class="text-white">Commerce</span><span style="color:#0466C8">Elite</span></h3>
                <p class="text-sm text-white/70 mt-3">La plateforme de gestion complète pour les commerçants béninois. Gestion de stock, ventes, épargne et pilotage — tout en un.</p>
                <div class="mt-5 flex items-center gap-3 text-white/70">
                    <a href="#" aria-label="Facebook" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition-colors">f</a>
                    <a href="#" aria-label="LinkedIn" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition-colors">in</a>
                    <a href="#" aria-label="Twitter" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition-colors">X</a>
                </div>
            </div>

            <!-- Product -->
            <div>
                <h4 class="font-semibold mb-4">Produit</h4>
                <ul class="space-y-3 text-sm text-white/70">
                    <li><a href="{{ route('landing.features') }}" class="hover:text-white transition-colors">Fonctionnalités</a></li>
                    <li><a href="{{ route('landing.pricing') }}" class="hover:text-white transition-colors">Tarifs</a></li>
                    <li><a href="{{ route('landing.help') }}" class="hover:text-white transition-colors">Centre d'aide</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Nouvelles fonctionnalités</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h4 class="font-semibold mb-4">Support</h4>
                <ul class="space-y-3 text-sm text-white/70">
                    <li><a href="{{ route('landing.help') }}" class="hover:text-white transition-colors">Centre d'aide</a></li>
                    <li><a href="{{ route('landing.help') }}#faq" class="hover:text-white transition-colors">FAQ</a></li>
                    <li><a href="{{ route('landing.help') }}#contact" class="hover:text-white transition-colors">Contact</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Documentation</a></li>
                </ul>
            </div>

            <!-- Legal -->
            <div>
                <h4 class="font-semibold mb-4">Légal</h4>
                <ul class="space-y-3 text-sm text-white/70">
                    <li><a href="#" class="hover:text-white transition-colors">À propos</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Conditions d'utilisation</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Politique de confidentialité</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Mentions légales</a></li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="border-t border-white/10">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-white/60">
                    <p>&copy; {{ date('Y') }} CommerceElite. Tous droits réservés.</p>
                    <div class="flex items-center gap-4">
                        <span>Fait pour les commerçants béninois 🇧🇯</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>

@stack('scripts')
</body>
</html>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-3">Legal</h4>
                <ul class="space-y-2 text-sm text-white/70">
                    <li><a href="#" class="hover:text-white">CGU</a></li>
                    <li><a href="#" class="hover:text-white">Confidentialite</a></li>
                    <li><a href="#" class="hover:text-white">Mentions legales</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-sm text-white/70">
            © 2026 CommerceElite - Fait au Benin
        </div>
    </footer>
</div>
@stack('scripts')
</body>
</html>
