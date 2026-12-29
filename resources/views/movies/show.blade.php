@use('App\Models\Booking')

@php
    $value = $selected->format('Y-m-d H:i');
    $canBook = ! auth()->user()?->is_admin;
    $picked = old('showing') === $value ? (array) old('seats', []) : [];
@endphp

<x-layout :title="$movie->name" :description="$movie->description">
    <div class="billboard-image relative -z-10 h-[42svh] overflow-hidden">
        <img src="{{ $movie->image('medium') }}" alt="" fetchpriority="high" class="size-full object-cover object-top">
    </div>
    <div class="page-x -mt-16 grid gap-x-16 gap-y-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,34rem)]">
        <div>
            <h1 class="title wrap-anywhere">{{ $movie->name }}</h1>
            <p class="mt-5 text-lg font-semibold">{{ $movie->format }}, ₱{{ number_format($movie->price) }} per seat</p>
            <p class="mt-2 max-w-2xl text-lg text-muted wrap-anywhere">{{ $movie->description }}</p>
            <h2 class="mt-9 mb-3 text-xl font-bold">Day</h2>
            <nav aria-label="Day" class="flex flex-wrap gap-2">
                @foreach ($days as $showings)
                    @php($target = $showings->first(fn ($startsAt) => $startsAt->format('H:i') === $selected->format('H:i')) ?? $showings->first())
                    @php($isPicked = $target->isSameDay($selected))
                    <a href="{{ route('movies.show', [$movie, 'showing' => $target->format('Y-m-d H:i')]) }}" @if ($isPicked) aria-current="true" @endif @class(['btn', 'btn-primary' => $isPicked])>{{ $target->isToday() ? 'Today' : $target->format('D, M j') }}</a>
                @endforeach
            </nav>
            <h2 class="mt-7 mb-3 text-xl font-bold">Showtime</h2>
            <nav aria-label="Showtime" class="flex flex-wrap gap-2">
                @foreach ($days[$selected->toDateString()] as $startsAt)
                    <a href="{{ route('movies.show', [$movie, 'showing' => $startsAt->format('Y-m-d H:i')]) }}" @if ($startsAt->eq($selected)) aria-current="true" @endif @class(['btn', 'btn-primary' => $startsAt->eq($selected)])>{{ $startsAt->format('g:i A') }}</a>
                @endforeach
            </nav>
        </div>
        <form method="post" action="{{ route('bookings.store', $movie) }}" data-booking data-price="{{ $movie->price }}" data-max="{{ Booking::MAX_SEATS }}" class="rounded-box bg-base-200 p-3 max-[22.5rem]:-mx-2 sm:p-7">
            @csrf
            <input type="hidden" name="showing" value="{{ $value }}">
            <x-errors class="mb-5" />
            <fieldset>
                <legend class="text-xl font-bold">Pick up to {{ Booking::MAX_SEATS }} seats</legend>
                <p class="mt-1 text-muted">{{ $selected->format('l, F j, g:i A') }}</p>
                <div class="mx-auto mt-6 mb-1 h-1.5 w-4/5 rounded-full bg-primary"></div>
                <p class="mb-5 text-center text-sm text-muted">Screen</p>
                <div class="seats">
                    @foreach (Booking::ROWS as $row)
                        <span aria-hidden="true" class="text-sm text-muted">{{ $row }}</span>
                        @foreach (range(1, Booking::SEATS_PER_ROW) as $number)
                            @php($seat = $row.$number)
                            @php($isTaken = in_array($seat, $taken, true))
                            <input type="checkbox" name="seats[]" value="{{ $seat }}" aria-label="{{ $seat }}" title="{{ $isTaken ? $seat.' is taken' : $seat }}" autocomplete="off" @disabled($isTaken) @checked(! $isTaken && in_array($seat, $picked, true)) data-number="{{ $number }}" @class(['seat', 'seat-taken' => $isTaken])>
                            @if ($number === 5)
                                <span aria-hidden="true"></span>
                            @endif
                        @endforeach
                    @endforeach
                </div>
            </fieldset>
            <ul class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-sm text-muted">
                <li class="flex items-center gap-2"><span aria-hidden="true" class="size-4 rounded-sm bg-base-300"></span>Open</li>
                <li class="flex items-center gap-2"><span aria-hidden="true" class="size-4 rounded-sm bg-primary"></span>Your seats</li>
                <li class="flex items-center gap-2"><span aria-hidden="true" class="seat-taken size-4 rounded-sm"></span>Taken</li>
            </ul>
            <output class="mt-6 block text-lg font-semibold"></output>
            @guest
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg mt-4 w-full">Log in to book</a>
            @elseif ($canBook)
                <button type="submit" class="btn btn-primary btn-lg mt-4 w-full">Book seats</button>
                <p class="mt-3 text-center text-muted">Pay at the counter</p>
            @else
                <p class="mt-4 text-muted">Admin accounts cannot book seats.</p>
            @endguest
        </form>
    </div>
</x-layout>
