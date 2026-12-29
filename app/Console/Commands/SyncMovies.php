<?php

namespace App\Console\Commands;

use App\Actions\ImportMovies;
use Illuminate\Console\Command;

class SyncMovies extends Command
{
    protected $signature = 'metflix:sync';

    protected $description = 'Import the movies now in cinemas';

    public function handle(ImportMovies $import): void
    {
        $this->info("Imported {$import->run()} movies.");
    }
}
