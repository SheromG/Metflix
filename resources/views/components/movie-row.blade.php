@props(['title', 'movies'])

<section class="page-x">
    <div class="flex items-end justify-between gap-4">
        <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ $title }}</h2>
        <div class="flex">
            @foreach (['Show earlier movies' => [-1, 'M15 5l-7 7 7 7'], 'Show more movies' => [1, 'M9 5l7 7-7 7']] as $label => [$direction, $path])
                <button type="button" aria-label="{{ $label }}" data-scroll="{{ $direction }}" class="btn btn-square btn-ghost">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-7"><path d="{{ $path }}" /></svg>
                </button>
            @endforeach
        </div>
    </div>
    <ul class="row">
        @foreach ($movies as $movie)
            <li>
                <a href="{{ route('movies.show', $movie) }}" class="relative flex aspect-video w-full items-end overflow-hidden rounded-field bg-neutral-800 text-left text-white transition-transform duration-300 hover:z-10 hover:scale-106 focus-visible:z-10 motion-reduce:transition-none">
                    <img src="{{ $movie->image() }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover">
                    <span class="relative w-full bg-linear-to-t from-black via-black/75 to-transparent px-4 pt-14 pb-3">
                        <span class="line-clamp-2 text-lg leading-tight font-bold">{{ $movie->name }}</span>
                        <span class="mt-1 block">{{ $movie->format }}, ₱{{ number_format($movie->price) }}</span>
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
</section>
