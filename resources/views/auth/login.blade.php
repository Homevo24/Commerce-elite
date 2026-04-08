<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — {{ config('app.name', 'CommerceElite') }}</title>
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

            <h1 class="text-2xl font-bold leading-tight" style="color:#001233;">Bon retour 👋</h1>
            <p class="mt-1.5 text-[13px]" style="color:#5a6a7e;">Accédez à votre espace pour piloter stocks, ventes et épargne.</p>

            <x-auth-session-status class="mb-3 mt-3" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-3.5" x-data="{ showPassword: false }">
                @csrf

                <div>
                    <label for="email" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Adresse email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-4 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                               style="font-family: 'Poppins', sans-serif;">
                    </div>
                    @error('email')
                        <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Mot de passe</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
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

                <div class="flex items-center justify-between gap-3 text-[12px]">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none" style="color:#5a6a7e;">
                        <input type="checkbox" name="remember" class="rounded border-gray-300" style="accent-color:#0466C8;">
                        <span>Se souvenir de moi</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-medium hover:underline shrink-0" style="color:#0466C8;">Mot de passe oublié ?</a>
                    @endif
                </div>

                <button type="submit"
                        class="w-full rounded-[10px] py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#023E8A]"
                        style="background-color:#001233;">
                    Se connecter
                </button>
            </form>

            <div class="my-5 flex items-center gap-4">
                <div class="flex-1 border-t border-gray-200"></div>
                <span class="text-[13px] shrink-0 text-gray-400">ou</span>
                <div class="flex-1 border-t border-gray-200"></div>
            </div>

            @if (Route::has('register'))
                <p class="text-[13px] text-center" style="color:#5a6a7e;">
                    Pas encore de compte ?
                    <a href="{{ route('register') }}" class="font-semibold hover:underline" style="color:#0466C8;">Créer un compte</a>
                </p>
            @endif
        </div>
    </div>

    {{-- Panneau droit : image Bio Guéra + texte marketing (desktop uniquement ; sous-bloc dans la page blanche) --}}
    <div class="hidden lg:block w-full lg:w-[min(46%,520px)] xl:w-[min(42%,560px)] shrink-0 px-4 pb-8 pt-2 sm:px-6 lg:px-6 lg:py-8 lg:pl-2 order-2">
        <div class="relative h-[min(420px,55vh)] sm:h-[min(460px,50vh)] lg:h-[min(calc(100vh-4rem),640px)] lg:min-h-[520px] overflow-hidden rounded-[2rem] shadow-lg border border-gray-100"
             style="clip-path: polygon(0% 0, 100% 0, 100% 100%, 0 100%);">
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
                        Fier du Bénin · Commerce structuré
                    </span>
                    <h2 class="mt-4 text-2xl xl:text-3xl font-bold text-white leading-tight">
                        L’élan du commerce,<br>
                        <span style="color:#7ec8ff;">comme un symbole national.</span>
                    </h2>
                    <p class="mt-3 text-sm max-w-md leading-relaxed" style="color: rgba(255,255,255,0.88);">
                        CommerceElite s’inspire de la force et de la vision qui bâtissent le Bénin : outil simple pour suivre vos stocks,
                        encaisser en FCFA, épargner et décider de vos réapprovisionnements — au rythme de votre terrain.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-x-8 gap-y-4">
                        <div>
                            <p class="text-white font-bold text-lg leading-tight">100 % FCFA</p>
                            <p class="text-sm mt-1" style="color: rgba(255,255,255,0.72);">comptabilité locale</p>
                        </div>
                        <div>
                            <p class="text-white font-bold text-lg leading-tight">Pilotage</p>
                            <p class="text-sm mt-1" style="color: rgba(255,255,255,0.72);">stocks & ventes</p>
                        </div>
                        <div>
                            <p class="text-white font-bold text-lg leading-tight">Sécurisé</p>
                            <p class="text-sm mt-1" style="color: rgba(255,255,255,0.72);">vos données</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile / tablette : message sous le formulaire --}}
    <div class="lg:hidden order-3 px-4 pb-8 pt-1">
        <div class="max-w-xl mx-auto rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
            <p class="text-[11px] font-semibold uppercase tracking-wide" style="color:#001233;">CommerceElite · Bénin</p>
            <p class="mt-2 text-sm leading-relaxed" style="color:#5a6a7e;">
                Gérez votre activité avec la même exigence : stocks, ventes, épargne et aide à l’achat, pensés pour les commerçants.
            </p>
        </div>
    </div>
</div>

<style>[x-cloak]{display:none!important;}</style>
</body>
</html>
