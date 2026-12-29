<x-auth-page title="Admin log in" :action="route('admin.login.store')" button="Log in as admin">
    <x-field label="Email" name="email" type="email" autocomplete="username" />
    <x-field label="Password" name="password" type="password" autocomplete="current-password" />
    <x-slot:after>Booking a movie? <a href="{{ route('login') }}" class="inline-block py-2 font-semibold text-base-content underline underline-offset-4">Use the customer log in</a></x-slot:after>
</x-auth-page>
