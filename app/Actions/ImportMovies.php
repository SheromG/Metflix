<?php

namespace App\Actions;

use App\Models\Movie;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ImportMovies
{
    private const API = 'https://v3-cinemeta.strem.io/catalog/movie';

    private const FRESH_KEY = 'movies-imported';

    private const DAYS_IN_CINEMAS = 60;

    private const LIMIT = 24;

    public function runIfStale(): void
    {
        if (! Cache::add(self::FRESH_KEY, true, now()->addMinutes(10))) {
            return;
        }

        if (Movie::exists()) {
            defer(fn () => rescue(fn () => $this->run()));
        } else {
            rescue(fn () => $this->run());
        }
    }

    public function run(): int
    {
        $movies = $this->fetch();

        DB::transaction(function () use ($movies) {
            Movie::whereNotIn('imdb_id', array_column($movies, 'imdb_id'))->update(['is_current' => false]);

            foreach ($movies as $movie) {
                Movie::updateOrCreate(['imdb_id' => $movie['imdb_id']], [...$movie, 'is_current' => true]);
            }

            if (Movie::showing()->where('format', Movie::IMETFLIX)->doesntExist() && $featured = Movie::showing()->where('imdb_id', $movies[0]['imdb_id'])->first()) {
                $featured->useImetflix();
                $featured->update(['format' => Movie::IMETFLIX, 'price' => Movie::IMETFLIX_PRICE]);
            }
        });

        Cache::put(self::FRESH_KEY, true, now()->addDay());

        return count($movies);
    }

    /** @return non-empty-list<array{imdb_id: string, name: string, description: string, released_on: string}> */
    private function fetch(): array
    {
        $year = today()->year;

        $responses = Http::pool(fn (Pool $pool) => array_map(
            fn (string $catalog) => $pool->timeout(15)->get(self::API."/{$catalog}.json"),
            ['top', "year/genre={$year}", 'year/genre='.($year - 1)],
        ));

        $movies = collect($responses)
            ->flatMap(function (Response|Throwable $response) {
                if ($response instanceof Throwable) {
                    throw $response;
                }

                return $response->throw()->json('metas') ?? [];
            })
            ->map(fn (mixed $movie) => $this->read($movie))
            ->filter()
            ->unique('imdb_id')
            ->take(self::LIMIT)
            ->values()
            ->all();

        if ($movies === []) {
            throw new RuntimeException('The movie API returned no current movies.');
        }

        return $movies;
    }

    /** @return array{imdb_id: string, name: string, description: string, released_on: string}|null */
    private function read(mixed $movie): ?array
    {
        $id = data_get($movie, 'id');
        $name = data_get($movie, 'name');
        $description = data_get($movie, 'description');
        $released = substr((string) data_get($movie, 'released'), 0, 10);

        if (! is_string($id) || ! preg_match('/^tt\d+$/', $id) || blank($name) || blank($description)) {
            return null;
        }

        if ($released < today()->subDays(self::DAYS_IN_CINEMAS)->toDateString() || $released > today()->toDateString()) {
            return null;
        }

        return [
            'imdb_id' => $id,
            'name' => Str::limit($name, 200),
            'description' => Str::limit($description, 500),
            'released_on' => $released,
        ];
    }
}
