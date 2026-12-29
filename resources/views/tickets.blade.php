<x-layout title="My tickets" description="See the tickets you booked, or cancel a booking.">
    <div class="page-x pt-32">
        <h1 class="title mb-10">My tickets</h1>
        @if ($bookings->isEmpty())
            <p class="mb-6 text-xl">You have no tickets yet.</p>
            <a href="{{ route('movies') }}" class="btn btn-primary btn-lg">See the movies</a>
        @endif
        <ul class="grid gap-5 xl:grid-cols-2">
            @foreach ($bookings as $booking)
                <li class="flex overflow-hidden rounded-box bg-base-200 max-sm:flex-col">
                    <img src="{{ $booking->movie->image() }}" alt="" loading="lazy" class="shrink-0 object-cover max-sm:aspect-video sm:w-52">
                    <div class="stub flex min-w-0 flex-1 flex-col p-5 sm:p-6">
                        <h2 class="text-2xl leading-tight font-bold wrap-anywhere">{{ $booking->movie->name }}</h2>
                        <p class="mt-1 text-muted">{{ $booking->format }}, ticket number {{ $booking->id }}</p>
                        <p class="mt-4 text-lg font-bold">{{ $booking->starts_at->format('D, M j, g:i A') }}</p>
                        <p class="text-lg">{{ Str::plural('Seat', $booking->seats->count()) }} {{ $booking->seats->pluck('seat')->join(', ') }}</p>
                        <div class="mt-auto flex flex-wrap items-center justify-between gap-3 pt-4">
                            @if ($booking->starts_at->isFuture())
                                <p class="text-lg">Pay <strong>₱{{ number_format($booking->total) }}</strong> at the counter</p>
                                <button type="button" command="show-modal" commandfor="cancel-{{ $booking->id }}" class="btn btn-outline">Cancel booking</button>
                                <dialog id="cancel-{{ $booking->id }}" aria-labelledby="cancel-title-{{ $booking->id }}" class="modal modal-bottom sm:modal-middle">
                                    <div class="modal-box bg-base-100 sm:p-10">
                                        <h3 id="cancel-title-{{ $booking->id }}" class="mb-4 text-3xl font-black tracking-tight">Cancel this booking?</h3>
                                        <p class="text-lg">Your seats for {{ $booking->movie->name }} will open for others.</p>
                                        <form method="post" action="{{ route('bookings.destroy', $booking) }}" class="mt-8 flex flex-wrap justify-end gap-3">
                                            @csrf
                                            @method('delete')
                                            <button type="button" command="close" commandfor="cancel-{{ $booking->id }}" class="btn btn-ghost btn-lg">Keep it</button>
                                            <button type="submit" class="btn btn-primary btn-lg">Cancel booking</button>
                                        </form>
                                    </div>
                                </dialog>
                            @else
                                <p class="text-lg text-muted">This movie has already started</p>
                            @endif
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</x-layout>
