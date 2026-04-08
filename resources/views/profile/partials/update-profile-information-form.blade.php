<section style="font-family: 'Poppins', sans-serif;">
    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        {{-- Nom --}}
        <div>
            <label for="name" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Nom complet</label>
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </span>
                <input id="name" name="name" type="text" class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-4 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                       value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" style="font-family: 'Poppins', sans-serif;">
            </div>
            @error('name')
                <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Adresse email</label>
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
                <input id="email" name="email" type="email" class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-4 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                       value="{{ old('email', $user->email) }}" required autocomplete="username" style="font-family: 'Poppins', sans-serif;">
            </div>
            @error('email')
                <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
            @enderror

            {{-- Email verification status --}}
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-3 rounded-lg border-l-4" style="background:#fef3c7; border-color:#f59e0b; color:#92400e;">
                    <p class="text-xs">
                        ⚠️ Votre adresse e-mail n'est pas vérifiée.
                        <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="inline">
                            @csrf
                            <button type="submit" class="font-semibold hover:underline" style="color:#0466C8;">Cliquez ici pour renvoyer l'e-mail.</button>
                        </form>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="text-xs mt-1" style="color:#059669;">✓ Un nouveau lien de vérification a été envoyé.</p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Bouton --}}
        <div class="pt-2">
            <button type="submit"
                    class="px-4 py-2.5 text-sm font-semibold text-white rounded-[10px] transition-colors duration-200 hover:bg-[#023E8A]"
                    style="background-color:#001233;">
                Enregistrer les modifications
            </button>

            @if (session('status') === 'profile-updated')
                <span class="ml-3 text-xs font-medium" style="color:#059669;" x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)">
                    ✓ Profil mis à jour avec succès
                </span>
            @endif
        </div>
    </form>
</section>
