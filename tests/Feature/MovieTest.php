<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MovieTest extends TestCase
{
    use RefreshDatabase;

    private function fakeMovies(array ...$movies): void
    {
        Http::fake(['v3-cinemeta.strem.io/*' => Http::response(['metas' => $movies])]);
    }

    private function movie(string $id, string $released, array $changes = []): array
    {
        return ['id' => $id, 'name' => "Movie {$id}", 'description' => 'A story.', 'released' => "{$released}T00:00:00.000Z", ...$changes];
    }

    public function test_only_complete_movies_now_in_cinemas_are_imported(): void
    {
        $this->travelTo('2027-01-05 12:00');
        $this->fakeMovies(
            $this->movie('tt1', '2027-01-01'),
            $this->movie('tt2', '2026-12-20'),
            $this->movie('tt3', '2027-01-06'),
            $this->movie('tt4', '2026-10-01'),
            $this->movie('tt5', '2027-01-01', ['description' => null]),
            $this->movie('tt6/../x', '2027-01-01'),
            ['id' => 'tt7'],
        );

        $this->artisan('metflix:sync')->assertSuccessful();

        $this->assertSame(['tt1', 'tt2'], Movie::orderBy('id')->pluck('imdb_id')->all());
        $this->assertSame('tt1', Movie::where('format', Movie::IMETFLIX)->sole()->imdb_id);
    }

    public function test_a_new_import_keeps_admin_choices_and_retires_old_movies(): void
    {
        $old = Movie::factory()->create(['imdb_id' => 'tt1']);
        $kept = Movie::factory()->create(['imdb_id' => 'tt2', 'price' => 450, 'is_hidden' => true]);
        $this->fakeMovies($this->movie('tt2', today()->toDateString()), $this->movie('tt3', today()->toDateString()));

        $this->artisan('metflix:sync')->assertSuccessful();

        $this->assertFalse($old->fresh()->is_current);
        $this->assertSame([450, true, 'Movie tt2'], [$kept->fresh()->price, $kept->fresh()->is_hidden, $kept->fresh()->name]);
    }

    public function test_the_site_stays_up_when_the_api_is_down(): void
    {
        Http::fake(['*' => Http::response('', 500)]);

        $this->get('/')->assertOk();
        $this->get('/movies')->assertOk()->assertSee('No movies are showing');

        $movie = Movie::factory()->create();
        $this->actingAs(User::factory()->admin()->create())->post('/admin/movies/refresh')->assertSessionHasErrors();
        $this->assertTrue($movie->fresh()->is_current);
    }

    public function test_the_first_visit_imports_movies(): void
    {
        $this->fakeMovies($this->movie('tt1', today()->toDateString()));

        $this->get('/movies')->assertOk()->assertSee('Movie tt1');
        $this->get('/')->assertOk();
        Http::assertSentCount(3);
    }

    public function test_customers_see_ten_movies_with_imetflix_first(): void
    {
        $this->fakeMovies();
        Movie::factory()->count(12)->create();
        $featured = Movie::factory()->create(['format' => Movie::IMETFLIX, 'released_on' => today()->subDays(50)->toDateString()]);

        $this->get('/')->assertViewHas('movies', fn ($movies) => $movies->count() === 10 && $movies->first()->is($featured));
        $this->get('/movies')->assertViewHas('movies', fn ($movies) => $movies->count() === 9)->assertSee($featured->name);
    }

    public function test_an_admin_changes_a_movie(): void
    {
        $last = Movie::factory()->create(['format' => Movie::IMETFLIX, 'price' => 750]);
        $movie = Movie::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->put("/admin/movies/{$movie->id}", ['price' => 800, 'format' => Movie::IMETFLIX, 'is_showing' => 1])->assertRedirect('/admin/movies');
        $this->assertSame([800, Movie::IMETFLIX], [$movie->fresh()->price, $movie->fresh()->format]);
        $this->assertSame([300, Movie::REGULAR], [$last->fresh()->price, $last->fresh()->format]);

        $this->put("/admin/movies/{$movie->id}", ['price' => 800, 'format' => Movie::IMETFLIX]);
        $this->assertTrue($movie->fresh()->is_hidden);

        $this->put("/admin/movies/{$movie->id}", ['price' => 0, 'format' => '3D'])->assertSessionHasErrors(['price', 'format']);
        $this->get('/admin/movies')->assertOk();
        $this->get('/admin/bookings')->assertOk();
    }
}
