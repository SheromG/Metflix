@use('App\Models\Movie')

<x-layout title="Manage movies">
    <div class="page-x pt-32">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
            <div>
                <h1 class="title">Manage movies</h1>
                <p class="mt-4 max-w-2xl text-lg text-muted">New movies arrive every day. IMetflix shows one movie at a time, so choosing one moves the last one back to 2D.</p>
            </div>
            <form method="post" action="{{ route('admin.movies.refresh') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg">Refresh movies</button>
            </form>
        </div>
        <x-errors class="mb-8" />
        @if ($movies->isEmpty())
            <p class="text-xl">There are no movies yet. Refresh to import them.</p>
        @endif
        <ul class="grid gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($movies as $movie)
                <li>
                    <img src="{{ $movie->image() }}" alt="" loading="lazy" @class(['aspect-video w-full rounded-field bg-base-200 object-cover', 'opacity-40' => $movie->is_hidden])>
                    <h2 class="mt-3 text-xl leading-tight font-bold wrap-anywhere">{{ $movie->name }}</h2>
                    <form method="post" action="{{ route('admin.movies.update', $movie) }}" class="mt-3 grid grid-cols-2 gap-3">
                        @csrf
                        @method('put')
                        <label>
                            <span class="mb-1 block text-muted">Price in pesos</span>
                            <input required type="number" name="price" min="1" max="100000" value="{{ $movie->price }}" class="input w-full border-muted">
                        </label>
                        <label>
                            <span class="mb-1 block text-muted">Format</span>
                            <select name="format" class="select w-full border-muted">
                                @foreach ([Movie::REGULAR, Movie::IMETFLIX] as $format)
                                    <option @selected($movie->format === $format)>{{ $format }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="is_showing" value="1" @checked(! $movie->is_hidden) class="toggle toggle-primary">
                            Show to customers
                        </label>
                        <button type="submit" aria-label="Save {{ $movie->name }}" class="btn">Save</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</x-layout>
