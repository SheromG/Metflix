<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'metflix:admin';

    protected $description = 'Create an admin account';

    public function handle(): int
    {
        $validator = Validator::make([
            'name' => $this->ask('Name'),
            'email' => $this->ask('Email'),
            'password' => $this->secret('Password, at least 8 characters'),
            'password_confirmation' => $this->secret('Password again'),
        ], [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:255', 'lowercase', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        (new User($validator->safe()->only(['name', 'email', 'password'])))->forceFill(['is_admin' => true])->save();
        $this->info('Admin created. Log in at '.route('admin.login'));

        return self::SUCCESS;
    }
}
