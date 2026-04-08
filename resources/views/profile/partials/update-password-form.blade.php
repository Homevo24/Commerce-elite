<section style="font-family: 'Poppins', sans-serif;">
    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        {{-- Mot de passe actuel --}}
        <div>
            <label for="current_password" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Mot de passe actuel</label>
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </span>
                <input id="current_password" name="current_password" type="password" class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-4 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                       autocomplete="current-password" style="font-family: 'Poppins', sans-serif;">
            </div>
            @error('current_password')
                <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nouveau mot de passe --}}
        <div>
            <label for="password" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Nouveau mot de passe</label>
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </span>
                <input id="password" name="password" type="password" class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-4 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                       autocomplete="new-password" style="font-family: 'Poppins', sans-serif;">
            </div>
            @error('password')
                <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirmer le mot de passe --}}
        <div>
            <label for="password_confirmation" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Confirmer le mot de passe</label>
            <div class="relative">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </span>
                <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-4 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                       autocomplete="new-password" style="font-family: 'Poppins', sans-serif;">
            </div>
            @error('password_confirmation')
                <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
            @enderror
        </div>

        {{-- Bouton --}}
        <div class="pt-2">
            <button type="submit"
                    class="px-4 py-2.5 text-sm font-semibold text-white rounded-[10px] transition-colors duration-200 hover:bg-[#023E8A]"
                    style="background-color:#001233;">
                Mettre à jour le mot de passe
            </button>

            @if (session('status') === 'password-updated')
                <span class="ml-3 text-xs font-medium" style="color:#059669;" x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)">
                    ✓ Mot de passe mis à jour avec succès
                </span>
            @endif
        </div>
    </form>
</section>
