<x-auth-page title="Log in" :action="route('login')" button="Log in">
    <x-field label="Email" name="email" type="email" autocomplete="username" />
    <x-field label="Password" name="password" type="password" autocomplete="current-password" />
    <x-slot:after>New to Metflix? <a href="{{ route('register') }}" class="inline-block py-2 font-semibold text-base-content underline underline-offset-4">Sign up</a></x-slot:after>
</x-auth-page>
