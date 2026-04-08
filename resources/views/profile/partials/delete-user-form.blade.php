<section style="font-family: 'Poppins', sans-serif;">
    <button
        type="button"
        @click="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-white rounded-[10px] transition-colors hover:bg-[#8B0000]"
        style="background-color:#780000;">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
        </svg>
        Supprimer mon compte
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <div class="p-6" style="font-family: 'Poppins', sans-serif;">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#fecaca;">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="color:#780000;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold" style="color:#780000;">Supprimer mon compte</h2>
                    <p class="text-sm mt-1" style="color:#5a6a7e;">Cette action est irréversible. Toutes vos données seront définitivement supprimées.</p>
                </div>
            </div>

            <form method="post" action="{{ route('profile.destroy') }}" class="mt-6 space-y-4">
                @csrf
                @method('delete')

                <div>
                    <label for="password" class="block text-[12px] font-semibold mb-1.5" style="color:#445566;">Confirmez avec votre mot de passe</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#8899BB]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="w-full rounded-[10px] border border-[#DCDFE5] bg-[#FAFAFA] pl-12 pr-4 py-2.5 text-sm outline-none ring-0 transition focus:border-[#0466C8] focus:ring-0"
                            placeholder="Votre mot de passe"
                            style="font-family: 'Poppins', sans-serif;">
                    </div>
                    @error('password')
                        <p class="text-xs mt-1.5" style="color:#780000;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">
                    <button type="button"
                            @click="$dispatch('close')"
                            class="px-4 py-2.5 text-sm font-semibold rounded-[10px] transition-colors border-2 border-[#DCDFE5] text-gray-700 hover:bg-[#f3f4f6]">
                        Annuler
                    </button>

                    <button type="submit"
                            class="px-4 py-2.5 text-sm font-semibold text-white rounded-[10px] transition-colors hover:bg-[#8B0000]"
                            style="background-color:#780000;">
                        Supprimer définitivement
                    </button>
                </div>
            </form>
        </div>
    </x-modal>
</section>
