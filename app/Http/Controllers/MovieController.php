<?php

namespace App\Http\Controllers;

use App\Actions\ImportMovies;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class MovieController extends Controller
{
    public function index(ImportMovies $import): View
    {
        $import->runIfStale();

        [$featured, $movies] = Movie::listed()->get()->partition(fn (Movie $movie) => $movie->format === Movie::IMETFLIX);

        return view('movies.index', ['featured' => $featured->first(), 'movies' => $movies]);
    }

    public function show(Request $request, int $movie): View
    {
        $movie = Movie::showing()->findOrFail($movie);
        $showings = Booking::openShowings();
        $selected = $showings->first(fn (Carbon $startsAt) => $startsAt->format('Y-m-d H:i') === $request->query('showing')) ?? $showings->first();

        if ($request->user() === null) {
            redirect()->setIntendedUrl($request->fullUrl());
        }

        return view('movies.show', [
            'movie' => $movie,
            'days' => $showings->groupBy(fn (Carbon $startsAt) => $startsAt->toDateString()),
            'selected' => $selected,
            'taken' => BookingSeat::where('movie_id', $movie->id)->where('starts_at', $selected)->pluck('seat')->all(),
        ]);
    }
}
