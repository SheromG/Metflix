<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('imdb_id')->unique();
            $table->string('name');
            $table->text('description');
            $table->date('released_on');
            $table->string('format')->default('2D');
            $table->unsignedInteger('price')->default(300);
            $table->boolean('is_current')->default(true);
            $table->boolean('is_hidden')->default(false);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('movie_id')->constrained()->restrictOnDelete();
            $table->dateTime('starts_at');
            $table->string('format');
            $table->unsignedInteger('total');
            $table->timestamps();
        });

        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('movie_id')->constrained()->restrictOnDelete();
            $table->dateTime('starts_at');
            $table->string('seat', 3);
            $table->unique(['movie_id', 'starts_at', 'seat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_seats');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('movies');
    }
};
