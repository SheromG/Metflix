<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

#[Fillable(['movie_id', 'starts_at', 'format', 'total'])]
class Booking extends Model
{
    public const SHOWTIMES = ['10:00', '12:30', '15:00', '17:30', '20:00'];

    public const DAYS = 7;

    public const MAX_SEATS = 10;

    public const ROWS = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

    public const SEATS_PER_ROW = 10;

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }

    /** @return Collection<int, Carbon> */
    public static function openShowings(): Collection
    {
        return collect(range(0, self::DAYS - 1))
            ->crossJoin(self::SHOWTIMES)
            ->map(fn (array $showing) => today()->addDays($showing[0])->setTimeFromTimeString($showing[1]))
            ->filter(fn (Carbon $startsAt) => $startsAt->isFuture())
            ->values();
    }

    /** @return list<string> */
    public static function seatNames(): array
    {
        return collect(self::ROWS)
            ->crossJoin(range(1, self::SEATS_PER_ROW))
            ->map(fn (array $seat) => $seat[0].$seat[1])
            ->all();
    }
}
