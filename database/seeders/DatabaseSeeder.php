<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Creates (or updates) the admin user from ADMIN_EMAIL / ADMIN_PASSWORD in .env.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        User::updateOrCreate(['email' => $email], [
            'name' => 'Admin',
            'password' => $password,
        ]);

        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Admin {$email} created with generated password: {$password}");
        }
    }
}
