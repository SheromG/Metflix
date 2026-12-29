@props(['title' => null, 'description' => 'Pick a movie, choose your seats and pay at the counter. A school project for booking cinema tickets.'])

@php
    $user = auth()->user();
    $pages = $user?->is_admin
        ? ['admin.movies' => 'Movies', 'admin.bookings' => 'Bookings']
        : ['movies' => 'Movies', 'tickets' => 'My tickets'];
@endphp

<!DOCTYPE html>
<html lang="en" data-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $description }}">
        <title>{{ $title ? $title.' | Metflix' : 'Metflix: Book movies easily' }}</title>
        <link rel="icon" href="{{ asset('icon.png') }}" type="image/png">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex flex-col">
        <header class="header page-x sticky top-0 z-30 -mb-20 flex h-20 items-center gap-4">
            <a href="{{ route('home') }}" class="md:mr-6"><x-logo class="w-28 sm:w-36" /></a>
            <nav aria-label="Pages" class="mr-auto max-md:fixed max-md:inset-x-3 max-md:bottom-3 max-md:rounded-box max-md:border max-md:border-base-300 max-md:bg-base-200">
                <ul class="flex justify-around">
                    @foreach ($pages as $route => $name)
                        <li>
                            <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif class="block px-4 py-3 whitespace-nowrap decoration-primary decoration-3 underline-offset-8 hover:underline aria-[current=page]:font-bold aria-[current=page]:underline">{{ $name }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
            @if ($user)
                <div class="flex min-w-0 items-center gap-2 max-md:ml-auto">
                    <span aria-hidden="true" class="grid size-9 shrink-0 place-items-center rounded-field bg-primary font-bold text-primary-content uppercase">{{ mb_substr($user->name, 0, 1) }}</span>
                    <span class="max-w-32 truncate max-lg:sr-only">{{ $user->name }}</span>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost px-2">Log out</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary max-md:ml-auto">Log in</a>
            @endif
        </header>
        <main class="flex-1">{{ $slot }}</main>
        <footer class="page-x pt-16 pb-28 text-center text-muted md:pb-10">
            <p>&copy; Sherom Granada. Not affiliated with Netflix. Movie details come from Cinemeta.</p>
            @guest
                <p class="mt-2"><a href="{{ route('admin.login') }}" class="inline-block py-2 underline underline-offset-4">Admin log in</a></p>
            @endguest
        </footer>
        <div role="status" class="toast toast-center pointer-events-none z-40 w-full max-w-sm px-3 whitespace-normal max-md:bottom-18 md:toast-end">
            @if (session('status'))
                <p class="message alert border-0 bg-neutral text-base text-neutral-content wrap-anywhere">{{ session('status') }}</p>
            @endif
        </div>
    </body>
</html>
