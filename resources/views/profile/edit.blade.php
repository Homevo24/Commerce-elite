@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" style="font-family: 'Poppins', sans-serif;">

    {{-- Informations personnelles --}}
    <div class="bg-white rounded-2xl border-2 border-[#DCDFE5] shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b-2 border-[#DCDFE5]">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background-color:#0466C8">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold" style="color:#001233;">Informations personnelles</h2>
                    <p class="text-xs mt-1" style="color:#5a6a7e;">Modifiez vos informations de compte et votre adresse e-mail.</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-6">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    {{-- Sécurité --}}
    <div class="bg-white rounded-2xl border-2 border-[#DCDFE5] shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b-2 border-[#DCDFE5]">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background-color:#0466C8">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold" style="color:#001233;">Sécurité</h2>
                    <p class="text-xs mt-1" style="color:#5a6a7e;">Mettez à jour votre mot de passe pour sécuriser votre compte.</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-6">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    {{-- Zone sensible --}}
    <div class="bg-white rounded-2xl border-2 shadow-sm overflow-hidden" style="border-color:#fecaca;">
        <div class="px-6 py-5 border-b-2" style="border-color:#fecaca;">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background-color:#fecaca;">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="color:#780000;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold" style="color:#780000;">Zone sensible</h2>
                    <p class="text-xs mt-1" style="color:#5a6a7e;">Supprimez définitivement votre compte si nécessaire.</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>

</div>
@endsection
