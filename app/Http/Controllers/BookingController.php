<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Movie;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        return view('tickets', [
            'bookings' => $request->user()->bookings()->with(['movie', 'seats'])->orderByDesc('starts_at')->get(),
        ]);
    }

    public function store(Request $request, int $movie): RedirectResponse
    {
        $movie = Movie::showing()->findOrFail($movie);

        $data = $request->validate([
            'showing' => ['required', 'string', Rule::in(Booking::openShowings()->map->format('Y-m-d H:i'))],
            'seats' => ['required', 'array', 'max:'.Booking::MAX_SEATS],
            'seats.*' => ['required', 'string', 'distinct', Rule::in(Booking::seatNames())],
        ], [
            'showing.*' => 'That showtime is no longer open. Pick another one.',
            'seats.required' => 'Pick at least one seat.',
            'seats.max' => 'You can book up to '.Booking::MAX_SEATS.' seats at a time.',
            'seats.*.*' => 'Pick seats from the seat map.',
        ]);

        $startsAt = Carbon::parse($data['showing']);

        try {
            $booking = DB::transaction(function () use ($request, $movie, $startsAt, $data) {
                $booking = $request->user()->bookings()->create([
                    'movie_id' => $movie->id,
                    'starts_at' => $startsAt,
                    'format' => $movie->format,
                    'total' => $movie->price * count($data['seats']),
                ]);

                $booking->seats()->createMany(array_map(
                    fn (string $seat) => ['movie_id' => $movie->id, 'starts_at' => $startsAt, 'seat' => $seat],
                    $data['seats'],
                ));

                return $booking;
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['seats' => 'Someone just took one of those seats. Pick again.']);
        }

        return to_route('tickets')->with('status', 'Booked. Please pay ₱'.number_format($booking->total).' at the counter.');
    }

    public function destroy(Request $request, int $booking): RedirectResponse
    {
        $booking = $request->user()->bookings()->findOrFail($booking);

        abort_if($booking->starts_at->isPast(), 403, 'This movie has already started.');

        $booking->delete();

        return to_route('tickets')->with('status', 'Booking cancelled.');
    }
}
