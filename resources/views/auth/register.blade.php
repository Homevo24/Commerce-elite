<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription — {{ config('app.name', 'CommerceElite') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen min-h-[100dvh] antialiased text-gray-900 overflow-x-hidden bg-white" style="font-family: 'Poppins', sans-serif;">

<div class="min-h-screen min-h-[100dvh] flex flex-col lg:flex-row lg:items-stretch">

    {{-- Zone formulaire : fond blanc plein viewport (partie gauche) --}}
    <div class="w-full lg:flex-1 flex flex-col justify-center px-5 py-10 sm:px-10 lg:px-14 xl:px-20 order-1">
        <div class="w-full max-w-xl mx-auto lg:mx-0">

            <div class="mb-4">
                <p class="text-xl font-bold tracking-tight" style="color:#001233;">CommerceElite</p>
                <div class="mt-1.5 w-8 h-1 rounded-full" style="background-color:#0466C8;"></div>
            </div>

            <h1 class="text-2xl font-bold leading-tight" style="color:#001233;">Créer votre compte</h1>
            <p class="mt-1.5 text-[13px]" style="color:#5a6a7e;">Rejoignez les commerçants qui structurent leur activité au Bénin.</p>

            <form method="POST" action="{{ route('register') }}" x-data="{ showPassword: false, showPasswordConfirm: false }">
                @csrf
                <div class="mt-5 space-y-3.5 lg:space-y-0 lg:grid lg:grid-cols-2 lg:gap-x-4 lg:gap-y-3 lg:items-start">
                <div class="lg:col-span-1">
                    <label for="name" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Nom complet</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                               class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-4 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                               style="font-family: 'Poppins', sans-serif;">
                    </div>
                    @error('name')
                        <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-1">
                    <label for="shop_name" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Nom de la boutique</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </span>
                        <input id="shop_name" type="text" name="shop_name" value="{{ old('shop_name') }}" autocomplete="organization" placeholder="Ex. : Ma Boutique Cotonou"
                               class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-4 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                               style="font-family: 'Poppins', sans-serif;">
                    </div>
                    @error('shop_name')
                        <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="email" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Adresse email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                               class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-4 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                               style="font-family: 'Poppins', sans-serif;">
                    </div>
                    @error('email')
                        <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-1">
                    <label for="password" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Mot de passe</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="new-password"
                               class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-20 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                               style="font-family: 'Poppins', sans-serif;">
                        <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-[12px] font-semibold px-1 py-0.5 rounded hover:opacity-80 transition"
                                style="color:#0466C8;">
                            <span x-show="!showPassword">Voir</span>
                            <span x-show="showPassword" x-cloak>Masquer</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-1">
                    <label for="password_confirmation" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Confirmer le mot de passe</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </span>
                        <input id="password_confirmation" :type="showPasswordConfirm ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password"
                               class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-20 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                               style="font-family: 'Poppins', sans-serif;">
                        <button type="button" @click="showPasswordConfirm = !showPasswordConfirm"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-[12px] font-semibold px-1 py-0.5 rounded hover:opacity-80 transition"
                                style="color:#0466C8;">
                            <span x-show="!showPasswordConfirm">Voir</span>
                            <span x-show="showPasswordConfirm" x-cloak>Masquer</span>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full rounded-[10px] py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#023E8A] lg:col-span-2"
                        style="background-color:#001233;">
                    Créer mon compte
                </button>
                </div>
            </form>

            <div class="my-5 flex items-center gap-4">
                <div class="flex-1 border-t border-gray-200"></div>
                <span class="text-[13px] shrink-0 text-gray-400">ou</span>
                <div class="flex-1 border-t border-gray-200"></div>
            </div>

            <p class="text-[13px] text-center" style="color:#5a6a7e;">
                Déjà un compte ?
                <a href="{{ route('login') }}" class="font-semibold hover:underline" style="color:#0466C8;">Se connecter</a>
            </p>
        </div>
    </div>

    {{-- Panneau droit : image Bio Guéra + texte marketing (desktop uniquement) --}}
    <div class="hidden lg:block w-full lg:w-[min(46%,520px)] xl:w-[min(42%,560px)] shrink-0 px-4 pb-8 pt-2 sm:px-6 lg:px-6 lg:py-8 lg:pl-2 order-2">
        <div class="relative h-[min(calc(100vh-4rem),640px)] lg:min-h-[520px] overflow-hidden rounded-[2rem] shadow-lg border border-gray-100"
             style="clip-path: polygon( 0, 100% 0, 100% 100%, 0 100%);">
            <div class="absolute inset-0 bg-cover bg-no-repeat scale-105"
                 style="background-image: url('{{ asset('images/bio-guera-1.jpg') }}'); background-position: center top;"></div>
            <div class="absolute inset-0"
                 style="background: linear-gradient(
                    165deg,
                    rgba(0, 18, 51, 0.88) 0%,
                    rgba(2, 62, 138, 0.72) 45%,
                    rgba(2, 62, 138, 0.35) 100%
                 );"></div>
            <div class="relative z-10 h-full flex flex-col justify-center p-8 sm:p-10 lg:p-10">
                <div class="max-w-lg">
                    <span class="inline-flex items-center rounded-full text-[11px] font-medium text-white px-[14px] py-1.5 border border-white/35 backdrop-blur-sm"
                          style="background: rgba(255,255,255,0.12);">
                        Nouveau commerçant · Bénin
                    </span>
                    <h2 class="mt-4 text-2xl xl:text-3xl font-bold text-white leading-tight">
                        Donnez une base solide<br>
                        <span style="color:#7ec8ff;">à votre commerce.</span>
                    </h2>
                    <p class="mt-3 text-sm max-w-md leading-relaxed" style="color: rgba(255,255,255,0.88);">
                        Inscrivez-vous pour suivre vos encaissements en FCFA, anticiper les ruptures de stock et mettre de côté votre épargne
                        — les mêmes exigences que sur le terrain, dans un outil clair et mobile.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-x-8 gap-y-4">
                        <div>
                            <p class="text-white font-bold text-lg leading-tight">Terrain</p>
                            <p class="text-sm mt-1" style="color: rgba(255,255,255,0.72);">pensé local</p>
                        </div>
                        <div>
                            <p class="text-white font-bold text-lg leading-tight">FCFA</p>
                            <p class="text-sm mt-1" style="color: rgba(255,255,255,0.72);">au centre</p>
                        </div>
                        <div>
                            <p class="text-white font-bold text-lg leading-tight">Croissance</p>
                            <p class="text-sm mt-1" style="color: rgba(255,255,255,0.72);">suivie mois après mois</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile / tablette : rappel sous le formulaire --}}
    <div class="lg:hidden order-3 px-4 pb-8 pt-1">
        <div class="max-w-xl mx-auto rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
            <p class="text-[11px] font-semibold uppercase tracking-wide" style="color:#001233;">Rejoindre CommerceElite</p>
            <p class="mt-2 text-sm leading-relaxed" style="color:#5a6a7e;">
                Une inscription rapide pour sécuriser vos ventes et votre épargne, au même rythme que votre boutique.
            </p>
        </div>
    </div>
</div>

<style>[x-cloak]{display:none!important;}</style>
</body>
</html>
