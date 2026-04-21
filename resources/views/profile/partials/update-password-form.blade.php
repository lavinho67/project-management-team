<section>
    <header class="mb-6">
        <h5 class="font-serif font-bold text-[#1a1a18] text-lg">
            {{ __('Update Password') }}
        </h5>

        <p class="text-[#6b6860] text-sm mt-1">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4 space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-[10px] uppercase tracking-widest text-[#6b6860] font-bold mb-2">{{ __('Current Password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="w-full bg-white border border-[#E8E4DC] text-[#1a1a18] text-sm rounded-sm px-4 py-2 focus:ring-0 focus:border-[#1a1a18] transition" autocomplete="current-password" />
            @if ($errors->updatePassword->has('current_password'))
                <div class="text-red-500 text-xs mt-2">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div>
            <label for="update_password_password" class="block text-[10px] uppercase tracking-widest text-[#6b6860] font-bold mb-2">{{ __('New Password') }}</label>
            <input id="update_password_password" name="password" type="password" class="w-full bg-white border border-[#E8E4DC] text-[#1a1a18] text-sm rounded-sm px-4 py-2 focus:ring-0 focus:border-[#1a1a18] transition" autocomplete="new-password" />
            @if ($errors->updatePassword->has('password'))
                <div class="text-red-500 text-xs mt-2">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-[10px] uppercase tracking-widest text-[#6b6860] font-bold mb-2">{{ __('Confirm Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full bg-white border border-[#E8E4DC] text-[#1a1a18] text-sm rounded-sm px-4 py-2 focus:ring-0 focus:border-[#1a1a18] transition" autocomplete="new-password" />
            @if ($errors->updatePassword->has('password_confirmation'))
                <div class="text-red-500 text-xs mt-2">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-[#E8E4DC]">
            <button type="submit" class="bg-[#1a1a18] text-white px-6 py-2 rounded-sm text-sm font-medium hover:bg-[#3f3f3a] transition-colors focus:ring-2 focus:ring-offset-2 focus:ring-[#1a1a18]">
                {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p class="text-[#a3b89e] text-sm font-medium m-0"
                   x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2000)">
                    <i class="fas fa-check-circle mr-1"></i>{{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
