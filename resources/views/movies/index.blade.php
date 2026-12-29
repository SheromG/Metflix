<x-layout title="Movies" description="See the movies now showing in IMetflix and 2D, and book your seats.">
    @if ($featured)
        <section class="relative isolate lg:flex lg:min-h-[min(80svh,54rem)] lg:items-center">
            <div class="billboard-image relative -z-10 aspect-4/3 overflow-hidden sm:aspect-video lg:absolute lg:inset-y-0 lg:right-[max(0rem,(100%-100rem)/2)] lg:aspect-auto lg:w-[min(72%,72rem)]">
                <img src="{{ $featured->image('medium') }}" alt="" fetchpriority="high" class="size-full object-cover">
            </div>
            <div class="page-x max-lg:-mt-10 lg:pt-20">
                <div class="max-w-2xl">
                    <h1 class="title wrap-anywhere lg:text-[clamp(3.5rem,5.5vw,5.5rem)]">{{ $featured->name }}</h1>
                    <p class="mt-5 text-xl font-semibold">Now showing in IMetflix</p>
                    <p class="mt-2 max-w-lg text-lg wrap-anywhere sm:text-xl lg:max-w-[min(32rem,31vw)]">{{ $featured->description }}</p>
                    <a href="{{ route('movies.show', $featured) }}" class="btn btn-neutral btn-xl mt-7 font-bold">Book for ₱{{ number_format($featured->price) }}</a>
                </div>
            </div>
        </section>
    @else
        <h1 class="title page-x pt-32">Movies</h1>
    @endif
    <div class="pt-12">
        @if ($movies->isNotEmpty())
            <x-movie-row title="Now showing in 2D" :movies="$movies" />
        @elseif (! $featured)
            <p class="page-x text-xl">No movies are showing right now. Please check again later.</p>
        @endif
    </div>
</x-layout>
