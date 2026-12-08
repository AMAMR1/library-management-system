<section class="stack">
    <header class="form-stack">
        <h2 class="section-title">{{ __('Profile Information') }}</h2>
        <p class="page-description">{{ __('Update your account profile information and email address.') }}</p>
    </header>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>
    <form method="post" action="{{ route('profile.update') }}" class="form-stack">
        @csrf
        @method('patch')
        <div class="form-group">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>
        <div class="form-group">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="stack">
                    <p class="page-description">{{ __('Your email address is unverified.') }}</p>
                    <button form="send-verification" class="text-link" type="submit">{{ __('Click here to re-send the verification email.') }}</button>
                    @if (session('status') === 'verification-link-sent')
                        <p class="saved-note" role="status">{{ __('A new verification link has been sent to your email address.') }}</p>
                    @endif
                </div>
            @endif
        </div>
        <div class="form-actions">
            <x-primary-button>{{ __('Save changes') }}</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p class="saved-note" role="status">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
