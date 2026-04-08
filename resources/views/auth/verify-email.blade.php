<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vérifier votre email — {{ config('app.name', 'CommerceElite') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen min-h-[100dvh] antialiased text-gray-900 overflow-x-hidden bg-white" style="font-family: 'Poppins', sans-serif;">

<div class="min-h-screen min-h-[100dvh] flex flex-col items-center justify-center px-5 py-10 sm:px-10">
    <div class="w-full max-w-md">

        {{-- Logo et titre --}}
        <div class="text-center mb-8">
            <div class="inline-block mb-4">
                <p class="text-2xl font-bold tracking-tight" style="color:#001233;">CommerceElite</p>
                <div class="mt-2 w-10 h-1.5 rounded-full mx-auto" style="background-color:#0466C8;"></div>
            </div>
            <h1 class="text-2xl font-bold leading-tight mt-6" style="color:#001233;">Vérifiez votre email</h1>
            <p class="mt-2 text-[13px]" style="color:#5a6a7e;">Nous venons de vous envoyer un lien de confirmation à votre adresse email.</p>
        </div>

        {{-- Message de succès si lien renvoyé --}}
        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 p-4 rounded-lg border-2 border-green-200 bg-green-50">
                <div class="flex gap-3">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-green-800">Lien de vérification envoyé</p>
                        <p class="text-xs text-green-700 mt-0.5">Un nouveau lien a été envoyé à votre adresse email.</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Instructions --}}
        <div class="mb-8 p-4 rounded-lg bg-[#FAFAFA] border border-[#DCDFE5]">
            <h3 class="text-sm font-semibold mb-2" style="color:#445566;">À faire :</h3>
            <ol class="text-xs space-y-1.5" style="color:#5a6a7e;">
                <li class="flex gap-2">
                    <span class="font-semibold flex-shrink-0">1.</span>
                    <span>Ouvrez votre boîte email</span>
                </li>
                <li class="flex gap-2">
                    <span class="font-semibold flex-shrink-0">2.</span>
                    <span>Cliquez sur le lien de confirmation dans l'email</span>
                </li>
                <li class="flex gap-2">
                    <span class="font-semibold flex-shrink-0">3.</span>
                    <span>Vous serez redirigé vers votre tableau de bord</span>
                </li>
            </ol>
        </div>

        {{-- Boutons --}}
        <div class="space-y-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                        class="w-full rounded-[10px] py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#023E8A]"
                        style="background-color:#001233;">
                    Renvoyer le lien de vérification
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full rounded-[10px] py-2.5 text-sm font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-[#e9ecef] transition-colors">
                    Changer de compte
                </button>
            </form>
        </div>

        {{-- Aide --}}
        <div class="mt-8 p-4 rounded-lg bg-blue-50 border border-blue-100">
            <p class="text-xs text-center" style="color:#445566;">
                Vous n'avez pas reçu l'email ?<br>
                <span style="color:#5a6a7e;">Consultez votre dossier "spam" ou</span><br>
                <form method="POST" action="{{ route('verification.send') }}" class="inline mt-1">
                    @csrf
                    <button type="submit" class="font-semibold hover:underline" style="color:#0466C8;">cliquez ici pour renvoyer</button>
                </form>
            </p>
        </div>

    </div>
</div>

<style>[x-cloak]{display:none!important;}</style>
</body>
</html>
