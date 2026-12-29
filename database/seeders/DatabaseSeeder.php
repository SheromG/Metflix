<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const PASSWORD = 'metflix123';

    private const ACCOUNTS = [
        ['email' => 'admin@metflix.test', 'name' => 'Metflix Admin', 'is_admin' => true],
        ['email' => 'sherom@metflix.test', 'name' => 'Sherom Granada', 'is_admin' => false],
        ['email' => 'user@metflix.test', 'name' => 'Metflix User', 'is_admin' => false],
    ];

    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('Test accounts have a public password, so they are never created on a live site.');

            return;
        }

        foreach (self::ACCOUNTS as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);

            if (! $user->exists) {
                $user->forceFill([...$account, 'password' => self::PASSWORD])->save();
            }
        }
    }
}
