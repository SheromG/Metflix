@php
    $wall = $movies->isEmpty() ? [] : collect(range(0, 48))->map(fn ($tile) => $movies[($tile % 7 + intdiv($tile, 7) * 3) % $movies->count()]);
    $questions = [
        'How do I pay?' => 'Pay at the cinema counter. Metflix never asks for a card.',
        'Can I pick my seats?' => 'Yes. Pick a movie, a day and a showtime, then choose up to '.App\Models\Booking::MAX_SEATS.' seats on the seat map.',
        'Can I cancel a booking?' => 'Yes, until the movie starts. Open My tickets and cancel it there.',
        'What is IMetflix?' => 'Our largest screen. It shows one movie at a time, and its tickets cost more than 2D tickets.',
        'Do I need an account?' => 'Only to book. Anyone can look at the movies and the open seats.',
    ];
@endphp

<x-layout>
    <div class="intro">
        <script>
            try { sessionStorage.getItem('intro') ? document.currentScript.parentElement.remove() : sessionStorage.setItem('intro', '1'); } catch {}
        </script>
        <div class="intro-logo"><x-logo animated class="w-full" /></div>
        <button type="button" class="btn btn-ghost absolute right-5 bottom-5 text-white hover:text-black">Skip intro</button>
    </div>
    <section class="page-x relative isolate grid min-h-[92svh] place-items-center py-28 text-center">
        <div aria-hidden="true" class="wall">
            <div class="wall-tiles">
                @foreach ($wall as $movie)
                    <div class="aspect-video overflow-hidden rounded-field bg-base-200"><img src="{{ $movie->image() }}" alt="" class="size-full object-cover"></div>
                @endforeach
            </div>
        </div>
        <div>
            <h1 class="title title-home">Book movies easily.</h1>
            <p class="mx-auto mt-6 mb-8 max-w-xl text-xl sm:text-2xl">Pick a movie, choose your seats and pay at the counter. Cancel anytime before it starts.</p>
            <a href="{{ auth()->check() ? route('movies') : route('register') }}" class="btn btn-primary btn-xl font-bold">{{ auth()->check() ? 'See the movies' : 'Get started' }}</a>
        </div>
    </section>
    <div class="arc"></div>
    @if ($movies->isNotEmpty())
        <div class="pt-14"><x-movie-row title="Now showing" :movies="$movies" /></div>
    @endif
    <section class="page-x pt-16">
        <h2 class="title mb-8">Before you book</h2>
        @foreach ($questions as $question => $answer)
            <details name="questions" class="question group mb-2 bg-base-200">
                <summary class="flex cursor-pointer items-center justify-between gap-4 p-5 text-xl font-medium hover:bg-base-300/50 sm:p-7 sm:text-2xl">
                    {{ $question }}
                    <span aria-hidden="true" class="text-4xl leading-none font-light transition-transform group-open:rotate-45 motion-reduce:transition-none">+</span>
                </summary>
                <p class="border-t-2 border-base-100 p-5 text-lg sm:p-7 sm:text-xl">{{ $answer }}</p>
            </details>
        @endforeach
    </section>
</x-layout>
