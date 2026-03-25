<section>
    <header class="mb-4">
        <h5 class="fw-bold" style="color: var(--text-primary);">
            {{ __('Update Password') }}
        </h5>

        <p class="small text-secondary">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="current_password" class="form-label text-secondary small text-uppercase fw-bold">{{ __('Current Password') }}</label>
            <input id="current_password" name="current_password" type="password" class="form-control form-control-premium" autocomplete="current-password" />
            @if ($errors->updatePassword->has('current_password'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="password" class="form-label text-secondary small text-uppercase fw-bold">{{ __('New Password') }}</label>
            <input id="password" name="password" type="password" class="form-control form-control-premium" autocomplete="new-password" />
            @if ($errors->updatePassword->has('password'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label text-secondary small text-uppercase fw-bold">{{ __('Confirm Password') }}</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control form-control-premium" autocomplete="new-password" />
            @if ($errors->updatePassword->has('password_confirmation'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary px-4 fw-bold">{{ __('Update Password') }}</button>

            @if (session('status') === 'password-updated')
                <p class="text-success small mb-0 fw-bold"
                   x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2000)">
                    <i class="fas fa-check-circle me-1"></i>{{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
