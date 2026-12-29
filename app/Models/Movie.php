<?php

namespace App\Models;

use Database\Factories\MovieFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['imdb_id', 'name', 'description', 'released_on', 'format', 'price', 'is_current', 'is_hidden'])]
class Movie extends Model
{
    /** @use HasFactory<MovieFactory> */
    use HasFactory;

    public const IMETFLIX = 'IMetflix';

    public const REGULAR = '2D';

    public const IMETFLIX_PRICE = 750;

    public const REGULAR_PRICE = 300;

    public const MAX_LISTED = 10;

    protected function casts(): array
    {
        return ['is_current' => 'boolean', 'is_hidden' => 'boolean'];
    }

    public function scopeShowing(Builder $query): void
    {
        $query->where('is_current', true)->where('is_hidden', false)->orderByDesc('released_on')->orderBy('id');
    }

    public function scopeListed(Builder $query): void
    {
        $query->orderByRaw('format = ? desc', [self::IMETFLIX])->showing()->limit(self::MAX_LISTED);
    }

    public function image(string $size = 'small'): string
    {
        return "https://images.metahub.space/background/{$size}/{$this->imdb_id}/img";
    }

    public function useImetflix(): void
    {
        static::where('format', self::IMETFLIX)
            ->whereKeyNot($this->id)
            ->update(['format' => self::REGULAR, 'price' => self::REGULAR_PRICE]);
    }
}
