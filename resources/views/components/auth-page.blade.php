@props(['title', 'action', 'button'])

<x-layout :title="$title">
    <div class="page-x grid min-h-[80svh] place-items-center pt-32">
        <div class="w-full max-w-md rounded-box bg-base-200 p-6 sm:p-10">
            <h1 class="mb-6 text-4xl font-black tracking-tight">{{ $title }}</h1>
            @env('demo')
                <p class="mb-6 rounded-field border border-muted p-4">This is a demo. Accounts and bookings can disappear at any time, and anyone can open the admin page. Do not use a real email or password.</p>
            @endenv
            <x-errors class="mb-6" />
            <form method="post" action="{{ $action }}" class="grid gap-5">
                @csrf
                {{ $slot }}
                <button type="submit" class="btn btn-primary btn-lg mt-2">{{ $button }}</button>
            </form>
            @isset($after)
                <p class="mt-6 text-muted">{{ $after }}</p>
            @endisset
        </div>
    </div>
</x-layout>
