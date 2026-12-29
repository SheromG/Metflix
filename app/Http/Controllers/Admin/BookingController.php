<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.bookings', [
            'bookings' => Booking::with(['user', 'movie', 'seats'])->latest('id')->simplePaginate(25),
        ]);
    }
}
