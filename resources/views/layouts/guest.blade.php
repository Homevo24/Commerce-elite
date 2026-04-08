<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'CommerceElite') }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" style="font-family: 'Inter', sans-serif;">
        <div class="min-h-screen flex" style="background:#001233;">

            {{-- Colonne gauche --}}
            <div class="hidden md:flex w-1/2 flex-col justify-center items-center p-16" style="background:#001233;">
                <div class="flex items-center gap-3 mb-2">
                    <svg class="w-12 h-12 flex-shrink-0" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="32" height="32" rx="8" fill="#0466C8"/>
                        <path d="M8 22l5-8 5 5 4-7 4 10" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="text-white font-bold text-4xl mt-1">CommerceElite</span>
                </div>
                <p class="text-lg mt-2" style="color:#93c5fd;">Gérez votre commerce intelligemment</p>

                <div class="mt-12 flex flex-col gap-4">
                    <div class="flex items-center gap-3 text-sm" style="color:rgba(255,255,255,0.8);">
                        <span class="text-xl">📦</span>
                        <span>Gérez vos stocks en temps réel</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm" style="color:rgba(255,255,255,0.8);">
                        <span class="text-xl">💰</span>
                        <span>Épargne automatique intelligente</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm" style="color:rgba(255,255,255,0.8);">
                        <span class="text-xl">🧠</span>
                        <span>Recommandations d'achat IA</span>
                    </div>
                </div>
            </div>

            {{-- Colonne droite --}}
            <div class="w-full md:w-1/2 bg-white md:rounded-l-3xl flex items-center justify-center p-5 sm:p-8 md:p-16 min-h-screen min-h-[100dvh]">
                <div class="w-full max-w-sm mx-auto">
                    {{ $slot }}
                </div>
            </div>

        </div>
    </body>
</html>
