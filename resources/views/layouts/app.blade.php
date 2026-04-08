<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'CommerceElite')) — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    @yield('styles')
</head>
<body x-data="{ sidebarOpen: false }"
      @keydown.escape.window="sidebarOpen = false"
      class="antialiased bg-[var(--sidebar-content-bg)] text-gray-800"
      style="font-family: 'Poppins', sans-serif;">

{{-- ═══════════════════════════════════════════════════
     SIDEBAR FIXE GAUCHE
════════════════════════════════════════════════════ --}}
<aside class="sidebar-aside fixed inset-y-0 left-0 z-40 flex flex-col w-64 shadow-sm transition-transform duration-200 lg:z-30 lg:translate-x-0"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

    {{-- Logo --}}
    <div class="flex items-center gap-2 px-6 py-5 border-b border-[#0A2A5E]">
        <svg class="w-7 h-7 flex-shrink-0" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="32" height="32" rx="8" fill="#0466C8"/>
            <path d="M8 22l5-8 5 5 4-7 4 10" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="text-lg font-bold tracking-tight text-white">CommerceElite</span>
    </div>

    {{-- Compteurs pour badges sidebar --}}
    @auth
    @php
        $sidebarUnreadAlerts = \App\Models\StockAlert::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        $unreadCount = auth()->user()->unreadNotifications()->count();
    @endphp
    @endauth

    {{-- Navigation : effet fusion item actif (coins concaves via CSS) --}}
    <nav class="sidebar-nav flex-1 px-3  py-4  overflow-y-auto">

        {{-- Tableau de bord --}}
        <a href="{{ route('dashboard') }}"
           class="sidebar-nav__link {{ request()->routeIs('dashboard') ? 'sidebar-nav__link--active' : '' }}">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M14 9q-.425 0-.712-.288T13 8V4q0-.425.288-.712T14 3h6q.425 0 .713.288T21 4v4q0 .425-.288.713T20 9zM4 13q-.425 0-.712-.288T3 12V4q0-.425.288-.712T4 3h6q.425 0 .713.288T11 4v8q0 .425-.288.713T10 13zm10 8q-.425 0-.712-.288T13 20v-8q0-.425.288-.712T14 11h6q.425 0 .713.288T21 12v8q0 .425-.288.713T20 21zM4 21q-.425 0-.712-.288T3 20v-4q0-.425.288-.712T4 15h6q.425 0 .713.288T11 16v4q0 .425-.288.713T10 21z" stroke-width="0.5" stroke="currentColor"/></svg>
            Tableau de bord
        </a>

        {{-- Stocks --}}
        <a href="{{ route('products.index') }}"
           class="sidebar-nav__link {{ request()->routeIs('products.*') ? 'sidebar-nav__link--active' : '' }}">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512"><path fill="currentColor" d="M440.9 136.3a4 4 0 0 0 0-6.91L288.16 40.65a64.14 64.14 0 0 0-64.33 0L71.12 129.39a4 4 0 0 0 0 6.91L254 243.88a4 4 0 0 0 4.06 0ZM54 163.51a4 4 0 0 0-6 3.49v173.89a48 48 0 0 0 23.84 41.39L234 479.51a4 4 0 0 0 6-3.46V274.3a4 4 0 0 0-2-3.46ZM272 275v201a4 4 0 0 0 6 3.46l162.15-97.23A48 48 0 0 0 464 340.89V167a4 4 0 0 0-6-3.45l-184 108a4 4 0 0 0-2 3.45" stroke-width="13" stroke="currentColor"/></svg>
            Stocks
            @if(($sidebarUnreadAlerts ?? 0) > 0)
                <span class="ml-auto text-xs font-bold text-white px-1.5 py-0.5 rounded-full"
                      style="background:#780000; min-width:1.25rem; text-align:center">
                    {{ $sidebarUnreadAlerts }}
                </span>
            @endif
        </a>

        {{-- Point de Vente --}}
        <a href="{{ route('sales.create') }}"
           class="sidebar-nav__link {{ request()->routeIs('sales.*') ? 'sidebar-nav__link--active' : '' }}">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 640 640"><path fill="currentColor" d="M24 48C10.7 48 0 58.7 0 72s10.7 24 24 24h45.3c3.9 0 7.2 2.8 7.9 6.6l52.1 286.3c6.2 34.2 36 59.1 70.8 59.1H456c13.3 0 24-10.7 24-24s-10.7-24-24-24H200.1c-11.6 0-21.5-8.3-23.6-19.7l-5.1-28.3H475c30.8 0 57.2-21.9 62.9-52.2l31-165.9c3.7-19.7-11.4-37.9-31.5-37.9H124.7l-.4-2c-4.8-26.6-28-46-55.1-46zm184 528c26.5 0 48-21.5 48-48s-21.5-48-48-48s-48 21.5-48 48s21.5 48 48 48m224 0c26.5 0 48-21.5 48-48s-21.5-48-48-48s-48 21.5-48 48s21.5 48 48 48" stroke-width="16" stroke="currentColor"/></svg>
            Point de Vente
        </a>

        {{-- Recommandations IA --}}
        <a href="{{ route('ai.index') }}"
           class="sidebar-nav__link {{ request()->routeIs('ai.*') ? 'sidebar-nav__link--active' : '' }}">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="m6.09 15.21l3.83-2.15l.06-.19l-.06-.1h-.19l-.64-.04l-2.19-.06l-1.9-.08l-1.84-.1l-.46-.1l-.43-.57l.04-.29l.39-.26l.56.05l1.23.08l1.85.13l1.34.08l1.99.21h.32l.04-.13l-.11-.08l-.08-.08l-1.91-1.3l-2.07-1.37l-1.08-.79l-.59-.4l-.3-.37l-.13-.82l.53-.59l.71.05l.18.05l.72.56l1.55 1.2l2.02 1.49l.3.25l.12-.08v-.06l-.12-.22l-1.1-1.99L7.5 5.12l-.52-.84l-.14-.5c-.05-.21-.08-.38-.08-.59l.61-.82l.33-.11l.81.11l.34.3l.5 1.15l.81 1.81l1.26 2.46l.37.73l.2.68l.07.21h.13v-.12l.1-1.38l.19-1.7l.19-2.19l.06-.62l.31-.74l.61-.4l.47.23l.39.56l-.05.36l-.23 1.5l-.45 2.36l-.3 1.58h.17l.2-.2l.8-1.06l1.34-1.68l.59-.67l.69-.73l.44-.35h.84l.62.92l-.28.95l-.86 1.09l-.71.93l-1.02 1.38l-.64 1.1l.06.09h.15l2.32-.51l1.25-.23l1.49-.26l.68.32l.07.32l-.27.66l-1.6.39l-1.87.37l-2.79.66l-.03.02l.04.05l1.26.12l.54.03h1.32l2.45.18l.64.42l.38.52l-.06.39l-.99.5l-1.33-.32l-3.1-.74l-1.06-.27h-.15v.09l.89.87l1.63 1.47l2.04 1.89l.1.47l-.26.37l-.28-.04l-1.79-1.35l-.69-.61l-1.56-1.32h-.1v.14l.36.53l1.9 2.86l.1.88l-.14.29l-.49.17l-.54-.1l-1.11-1.56l-1.15-1.76l-.93-1.58l-.11.06l-.55 5.89l-.26.3l-.59.23l-.49-.37l-.26-.61l.26-1.2l.32-1.56l.26-1.24l.23-1.54l.14-.51v-.03l-.12.01l-1.16 1.6l-1.77 2.39l-1.4 1.5l-.34.13l-.58-.3l.05-.54l.33-.48l1.94-2.46l1.17-1.53l.75-.88v-.13h-.05l-5.14 3.34l-.92.12l-.39-.37l.05-.61l.19-.2l1.55-1.06Z" stroke-width="0.5" stroke="currentColor"/></svg>
            Recommandations
        </a>

        {{-- Épargne --}}
        <a href="{{ route('savings.index') }}"
           class="sidebar-nav__link {{ request()->routeIs('savings.*') ? 'sidebar-nav__link--active' : '' }}">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512"><path fill="currentColor" d="M298.9 24.31c-14.9.3-25.6 3.2-32.7 8.4l-97.3 52.1l-54.1 73.59c-11.4 17.6-3.3 51.6 32.3 29.8l39-51.4c49.5-42.69 150.5-23.1 102.6 62.6c-23.5 49.6-12.5 73.8 17.8 84l13.8-46.4c23.9-53.8 68.5-63.5 66.7-106.9l107.2 7.7l-1-112.09zM244.8 127.7c-17.4-.3-34.5 6.9-46.9 17.3l-39.1 51.4c10.7 8.5 21.5 3.9 32.2-6.4c12.6 6.4 22.4-3.5 30.4-23.3c3.3-13.5 8.2-23 23.4-39m-79.6 96c-.4 0-.9 0-1.3.1c-3.3.7-7.2 4.2-9.8 12.2c-2.7 8-3.3 19.4-.9 31.6c2.4 12.1 7.4 22.4 13 28.8c5.4 6.3 10.4 8.1 13.7 7.4c3.4-.6 7.2-4.2 9.8-12.1c2.7-8 3.4-19.5 1-31.6c-2.5-12.2-7.5-22.5-13-28.8c-4.8-5.6-9.2-7.6-12.5-7.6m82.6 106.8c-7.9.1-17.8 2.6-27.5 7.3c-11.1 5.5-19.8 13.1-24.5 20.1c-4.7 6.9-5.1 12.1-3.6 15.2c1.5 3 5.9 5.9 14.3 6.3c8.4.5 19.7-1.8 30.8-7.3s19.8-13 24.5-20c4.7-6.9 5.1-12.2 3.6-15.2c-1.5-3.1-5.9-5.9-14.3-6.3c-1.1-.1-2.1-.1-3.3-.1m-97.6 95.6c-4.7.1-9 .8-12.8 1.9c-8.5 2.5-13.4 7-15 12.3c-1.7 5.4 0 11.8 5.7 18.7c5.8 6.8 15.5 13.3 27.5 16.9c11.9 3.6 23.5 3.5 32.1.9c8.6-2.5 13.5-7 15.1-12.3c1.6-5.4 0-11.8-5.8-18.7c-5.7-6.8-15.4-13.3-27.4-16.9c-6.8-2-13.4-2.9-19.4-2.8" stroke-width="13" stroke="currentColor"/></svg>
            Épargne
        </a>

        {{-- Notifications --}}
        <a href="{{ route('notifications.index') }}"
           class="sidebar-nav__link {{ request()->routeIs('notifications.*') ? 'sidebar-nav__link--active' : '' }}">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 20 20"><path fill="currentColor" d="M4 8a6 6 0 0 1 4.03-5.67a2 2 0 1 1 3.95 0A6 6 0 0 1 16 8v6l3 2v1H1v-1l3-2zm8 10a2 2 0 1 1-4 0z" stroke-width="0.5" stroke="currentColor"/></svg>
            Notifications
            @if(($unreadCount ?? 0) > 0)
                <span class="ml-auto bg-[#780000] text-white text-xs rounded-full px-2 py-0.5 font-medium">
                    {{ $unreadCount }}
                </span>
            @endif
        </a>

    </nav>

    {{-- Bas de sidebar : profil + déconnexion --}}
    @auth
    <div class="px-4 py-4 border-t border-[#0A2A5E]">
        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 mb-3 rounded-lg px-2 py-1.5 -mx-2 hover:bg-white/5 transition-colors"
           title="Modifier mon profil et ma sécurité">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0"
                 style="background-color:#0466C8">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-[#8899BB] truncate">{{ auth()->user()->shop_name }}</p>
            </div>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-[#8899BB] hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Déconnexion
            </button>
        </form>
    </div>
    @endauth
</aside>

{{-- ═══════════════════════════════════════════════════
     ZONE PRINCIPALE
════════════════════════════════════════════════════ --}}
<div x-show="sidebarOpen"
     x-cloak
     @click="sidebarOpen = false"
     class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

<div class="app-main-shell ml-0 min-h-screen flex flex-col bg-[var(--sidebar-content-bg)] lg:ml-64 pt-20">

    {{-- Header --}}
    <header class="fixed top-0 left-0 right-0 z-20 bg-white border-b border-gray-200 px-4 py-4 sm:px-6 lg:px-8 lg:left-64 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <button type="button"
                    @click="sidebarOpen = true"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-[#e9ecef] transition-colors lg:hidden"
                    aria-label="Ouvrir le menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <h1 class="text-lg sm:text-xl font-semibold text-gray-800 truncate">@yield('title', 'Tableau de bord')</h1>
        </div>
        <div class="flex items-center gap-3 sm:gap-4 text-xs sm:text-sm text-gray-500">
            <span class="hidden sm:inline">{{ now()->isoFormat('dddd D MMMM YYYY') }}</span>
            {{-- Cloche notifications --}}
            @auth
            <a href="{{ route('notifications.index') }}" class="relative p-1.5 rounded-lg hover:bg-[#e9ecef] transition-colors" title="Notifications">
                <svg class="w-6 h-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if(($unreadCount ?? 0) > 0)
                    <span class="absolute -top-0.5 -right-0.5 bg-[#780000] text-white text-[10px] rounded-full w-4 h-4 flex items-center justify-center font-bold leading-none">
                        {{ min(9, $unreadCount ?? 0) }}{{ ($unreadCount ?? 0) > 9 ? '+' : '' }}
                    </span>
                @endif
            </a>
            @endauth
        </div>
    </header>

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="mx-4 mt-4 flex items-center gap-3 px-4 py-3 rounded-lg border text-sm font-medium sm:mx-6 lg:mx-8"
         style="background:#f0fdf4; border-color:#bbf7d0; color:#1A7A4A">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mx-4 mt-4 flex items-center gap-3 px-4 py-3 rounded-lg border text-sm font-medium sm:mx-6 lg:mx-8"
         style="background:#fef2f2; border-color:#fecaca; color:#780000">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
        </svg>
        {{ session('error') }}
    </div>
    @endif

    @if(session('warning'))
    <div class="mx-4 mt-4 flex items-center gap-3 px-4 py-3 rounded-lg border text-sm font-medium sm:mx-6 lg:mx-8"
         style="background:#F4A261; border-color:#fde68a; color:#C1440E">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        {{ session('warning') }}
    </div>
    @endif

    {{-- Contenu de page --}}
    <main class="flex-1 min-w-0 px-4 py-5 sm:px-6 sm:py-6 lg:px-8">
        @yield('content')
    </main>
</div>

@yield('scripts')
</body>
</html>
