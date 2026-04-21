<section>
    <header class="mb-6">
        <h5 class="font-serif font-bold text-[#1a1a18] text-lg">
            {{ __('Profile Information') }}
        </h5>

        <p class="text-[#6b6860] text-sm mt-1">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-[10px] uppercase tracking-widest text-[#6b6860] font-bold mb-2">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" class="w-full bg-white border border-[#E8E4DC] text-[#1a1a18] text-sm rounded-sm px-4 py-2 focus:ring-0 focus:border-[#1a1a18] transition" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            @if ($errors->has('name'))
                <div class="text-red-500 text-xs mt-2">{{ $errors->first('name') }}</div>
            @endif
        </div>

        <div>
            <label for="email" class="block text-[10px] uppercase tracking-widest text-[#6b6860] font-bold mb-2">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="w-full bg-white border border-[#E8E4DC] text-[#1a1a18] text-sm rounded-sm px-4 py-2 focus:ring-0 focus:border-[#1a1a18] transition" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            @if ($errors->has('email'))
                <div class="text-red-500 text-xs mt-2">{{ $errors->first('email') }}</div>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4">
                    <p class="text-sm text-yellow-600 mb-2">
                        <i class="fas fa-exclamation-triangle mr-1"></i> {{ __('Your email address is unverified.') }}
                    </p>
                    <button form="send-verification" class="text-sm text-[#1a1a18] underline hover:text-[#6b6860] transition focus:outline-none">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-green-600 text-xs font-medium">
                            <i class="fas fa-check-circle mr-1"></i> {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-[#E8E4DC]">
            <button type="submit" class="bg-[#1a1a18] text-white px-6 py-2 rounded-sm text-sm font-medium hover:bg-[#3f3f3a] transition-colors focus:ring-2 focus:ring-offset-2 focus:ring-[#1a1a18]">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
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
