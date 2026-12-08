<x-app-layout>
    <div class="stack settings-stack">
        @include('partials.alerts')
        <section class="card card-pad">@include('profile.partials.update-profile-information-form')</section>
        <section class="card card-pad">@include('profile.partials.update-password-form')</section>
        <section class="card card-pad">@include('profile.partials.delete-user-form')</section>
    </div>
</x-app-layout>
