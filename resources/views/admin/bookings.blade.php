<x-layout title="Bookings">
    <div class="page-x pt-32">
        <h1 class="title mb-10">Bookings</h1>
        @if ($bookings->isEmpty())
            <p class="text-xl">There are no bookings yet.</p>
        @else
            <div tabindex="0" role="region" aria-label="Bookings" class="overflow-x-auto rounded-box bg-base-200">
                <table class="table text-base">
                    <thead class="text-muted">
                        <tr>
                            @foreach (['Ticket', 'Customer', 'Movie', 'Showtime', 'Seats', 'To pay'] as $heading)
                                <th scope="col">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td>{{ $booking->id }}</td>
                                <td>{{ $booking->user->name }}<br><span class="text-muted">{{ $booking->user->email }}</span></td>
                                <td>{{ $booking->movie->name }}<br><span class="text-muted">{{ $booking->format }}</span></td>
                                <td class="whitespace-nowrap">{{ $booking->starts_at->format('M j, g:i A') }}</td>
                                <td>{{ $booking->seats->pluck('seat')->join(', ') }}</td>
                                <td>₱{{ number_format($booking->total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <nav aria-label="Booking pages" class="mt-6 flex gap-3">
                @if ($bookings->previousPageUrl())
                    <a href="{{ $bookings->previousPageUrl() }}" class="btn">Newer</a>
                @endif
                @if ($bookings->nextPageUrl())
                    <a href="{{ $bookings->nextPageUrl() }}" class="btn">Older</a>
                @endif
            </nav>
        @endif
    </div>
</x-layout>
