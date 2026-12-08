<section class="stack">
    <header class="form-stack">
        <h2 class="section-title">{{ __('Update Password') }}</h2>
        <p class="page-description">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
    </header>
    <form method="post" action="{{ route('password.update') }}" class="form-stack">
        @csrf
        @method('put')
        <div class="form-group">
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" />
        </div>
        <div class="form-group">
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" />
        </div>
        <div class="form-group">
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>
        <div class="form-actions">
            <x-primary-button>{{ __('Save password') }}</x-primary-button>
            @if (session('status') === 'password-updated')
                <p class="saved-note" role="status">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
