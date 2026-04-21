<section x-data="{ confirmingUserDeletion: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
    <header class="mb-6">
        <h5 class="font-serif font-bold text-[#c78b8b] text-lg">
            {{ __('Delete Account') }}
        </h5>

        <p class="text-[#6b6860] text-sm mt-1">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button type="button" x-on:click="confirmingUserDeletion = true" class="bg-white border border-[#c78b8b] text-[#c78b8b] px-4 py-2 rounded-sm text-sm font-medium hover:bg-[#fcf3f3] transition-colors">
        {{ __('Delete Account') }}
    </button>

    <!-- Modal Background -->
    <div x-show="confirmingUserDeletion" x-cloak class="fixed inset-0 z-[1000] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div x-show="confirmingUserDeletion" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity bg-[#1a1a18] bg-opacity-70" aria-hidden="true" x-on:click="confirmingUserDeletion = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal Panel -->
            <div x-show="confirmingUserDeletion" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block w-full max-w-lg align-bottom bg-white border border-[#E8E4DC] rounded-sm text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle">
                
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    
                    <div class="px-6 py-4 border-b border-[#E8E4DC] flex justify-between items-center bg-[#FAFAF8]">
                        <h3 class="text-base font-bold text-[#c78b8b] uppercase tracking-widest text-xs" id="modal-title">
                            {{ __('Danger Zone') }}
                        </h3>
                        <button type="button" x-on:click="confirmingUserDeletion = false" class="text-[#6b6860] hover:text-[#1a1a18] transition focus:outline-none">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <div class="px-6 py-6 border-b border-[#E8E4DC]">
                        <h4 class="font-serif font-bold text-[#1a1a18] text-lg mb-2">Delete Your Account?</h4>
                        <p class="text-sm text-[#6b6860] mb-6">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>

                        <div>
                            <label for="password" class="block text-[10px] uppercase tracking-widest text-[#6b6860] font-bold mb-2">{{ __('Password') }}</label>
                            <input id="password" x-ref="password" name="password" type="password" class="w-full bg-white border border-[#E8E4DC] text-[#1a1a18] text-sm rounded-sm px-4 py-2 focus:ring-0 focus:border-[#c78b8b] transition" placeholder="{{ __('Password') }}" />
                            @if ($errors->userDeletion->has('password'))
                                <div class="text-red-500 text-xs mt-2">{{ $errors->userDeletion->first('password') }}</div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 bg-[#FAFAF8] flex justify-end gap-3">
                        <button type="button" x-on:click="confirmingUserDeletion = false" class="px-4 py-2 border border-[#E8E4DC] text-[#6b6860] text-sm font-medium rounded-sm hover:bg-white transition-colors bg-[#FAFAF8]">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="bg-[#c78b8b] text-white px-6 py-2 rounded-sm text-sm font-medium hover:bg-[#b07878] transition-colors focus:ring-2 focus:ring-offset-2 focus:ring-[#c78b8b]">
                            {{ __('Delete Account') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
