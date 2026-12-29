<x-auth-page title="Sign up" :action="route('register')" button="Create account">
    <x-field label="Name" name="name" autocomplete="name" maxlength="80" />
    <x-field label="Email" name="email" type="email" autocomplete="username" maxlength="255" />
    <x-field label="Password, at least 8 characters" name="password" type="password" autocomplete="new-password" minlength="8" />
    <x-field label="Password again" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" />
    <x-slot:after>Have an account? <a href="{{ route('login') }}" class="inline-block py-2 font-semibold text-base-content underline underline-offset-4">Log in</a></x-slot:after>
</x-auth-page>
