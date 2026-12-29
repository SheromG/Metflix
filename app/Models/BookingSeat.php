<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['movie_id', 'starts_at', 'seat'])]
class BookingSeat extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }
}
