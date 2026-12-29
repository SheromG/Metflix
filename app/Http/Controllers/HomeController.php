<?php

namespace App\Http\Controllers;

use App\Actions\ImportMovies;
use App\Models\Movie;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(ImportMovies $import): View
    {
        $import->runIfStale();

        return view('home', ['movies' => Movie::listed()->get()]);
    }
}
