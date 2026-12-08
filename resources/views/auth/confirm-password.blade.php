<x-guest-layout>
    <div class="auth-intro">
        <h1>{{ __('Confirm your password') }}</h1>
        <p>{{ __('This is a secure area of the application. Please confirm your password before continuing.') }}</p>
    </div>
    <form method="POST" action="{{ route('password.confirm') }}" class="form-stack">
        @csrf
        <div class="form-group">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" autofocus />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div class="form-actions">
            <x-primary-button>{{ __('Confirm') }}</x-primary-button>
        </div>
    </form>
</x-guest-layout>
