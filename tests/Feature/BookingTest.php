<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private const SHOWING = '2027-01-05 20:00';

    private Movie $movie;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2027-01-05 16:00');
        $this->movie = Movie::factory()->create(['price' => 300]);
    }

    private function book(array $seats, string $showing = self::SHOWING, ?User $user = null)
    {
        return $this->actingAs($user ?? User::factory()->create())
            ->post("/movies/{$this->movie->id}/bookings", ['showing' => $showing, 'seats' => $seats]);
    }

    public function test_a_user_books_seats_and_sees_the_ticket(): void
    {
        $this->book(['A1', 'A2'])->assertRedirect('/tickets');

        $this->assertSame(600, Booking::sole()->total);
        $this->get('/tickets')->assertOk()->assertSee('A1, A2')->assertSee('8:00 PM');
        $this->get("/movies/{$this->movie->id}?showing=".urlencode(self::SHOWING))->assertOk()->assertSee('A1 is taken')->assertDontSee('A3 is taken');
    }

    public function test_a_taken_seat_cannot_be_booked_again(): void
    {
        $this->book(['A1']);
        $this->book(['A2', 'A1'])->assertSessionHasErrors('seats');

        $this->assertSame(1, Booking::count());
        $this->assertSame(['A1'], BookingSeat::pluck('seat')->all());

        $this->book(['A1'], '2027-01-06 20:00')->assertRedirect('/tickets');
    }

    public function test_bad_seats_and_showtimes_are_refused(): void
    {
        $eleven = array_slice(Booking::seatNames(), 0, 11);

        foreach ([[], ['Z1'], ['A11'], ['A1', 'A1'], $eleven, [['A1']]] as $seats) {
            $this->book($seats)->assertSessionHasErrors();
        }

        foreach (['2027-01-05 15:00', '2027-01-05 20:01', '2027-01-12 20:00', 'soon'] as $showing) {
            $this->book(['A1'], $showing)->assertSessionHasErrors('showing');
        }

        $this->assertSame(0, Booking::count());
    }

    public function test_guests_admins_and_hidden_movies_cannot_book(): void
    {
        $this->post("/movies/{$this->movie->id}/bookings", ['showing' => self::SHOWING, 'seats' => ['A1']])->assertRedirect('/login');
        $this->book(['A1'], user: User::factory()->admin()->create())->assertForbidden();

        $this->movie->update(['is_hidden' => true]);
        $this->book(['A1'])->assertNotFound();
        $this->assertSame(0, Booking::count());
    }

    public function test_cancelling_frees_the_seats_and_only_the_owner_can_do_it(): void
    {
        $owner = User::factory()->create();
        $this->book(['A1'], user: $owner);
        $url = '/bookings/'.Booking::sole()->id;

        $this->actingAs(User::factory()->create())->delete($url)->assertNotFound();
        $this->actingAs($owner)->delete($url)->assertRedirect('/tickets');

        $this->assertSame(0, BookingSeat::count());
        $this->book(['A1'])->assertRedirect('/tickets');
    }

    public function test_a_started_movie_cannot_be_cancelled(): void
    {
        $owner = User::factory()->create();
        $this->book(['A1'], user: $owner);
        $this->travelTo('2027-01-05 20:01');

        $this->actingAs($owner)->delete('/bookings/'.Booking::sole()->id)->assertForbidden();
        $this->assertSame(1, Booking::count());
    }

    public function test_the_movie_page_opens_after_the_last_showtime_of_the_day(): void
    {
        $this->travelTo('2027-01-05 23:30');

        $this->get("/movies/{$this->movie->id}")->assertOk()->assertSee('Wednesday, January 6')->assertSee('Log in to book');
    }
}
