<?php

namespace App\Http\Controllers\Admin;

use App\Actions\ImportMovies;
use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class MovieController extends Controller
{
    public function index(): View
    {
        return view('admin.movies', [
            'movies' => Movie::where('is_current', true)->orderBy('is_hidden')->orderByDesc('released_on')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, Movie $movie): RedirectResponse
    {
        $data = $request->validate([
            'price' => ['required', 'integer', 'between:1,100000'],
            'format' => ['required', Rule::in([Movie::REGULAR, Movie::IMETFLIX])],
        ]);

        DB::transaction(function () use ($request, $movie, $data) {
            if ($data['format'] === Movie::IMETFLIX) {
                $movie->useImetflix();
            }

            $movie->update([...$data, 'is_hidden' => ! $request->boolean('is_showing')]);
        });

        return to_route('admin.movies')->with('status', "Saved {$movie->name}.");
    }

    public function refresh(ImportMovies $import): RedirectResponse
    {
        try {
            return to_route('admin.movies')->with('status', "Imported {$import->run()} movies.");
        } catch (Throwable $error) {
            report($error);

            return to_route('admin.movies')->withErrors('The movie list could not be reached. The current movies stay as they are.');
        }
    }
}
