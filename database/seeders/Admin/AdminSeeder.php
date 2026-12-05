<?php

namespace Database\Seeders\Admin;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Creates the first admin from .env. An existing account is never overwritten.
     */
    public function run(): void
    {
        ['name' => $name, 'email' => $email, 'password' => $password] = config('admin.seed');

        if (blank($email) || strlen((string) $password) < 12) {
            $this->command?->warn('Admin not created: set ADMIN_EMAIL and ADMIN_PASSWORD (12+ characters) in .env.');

            return;
        }

        Admin::firstOrCreate(['email' => $email], ['name' => $name, 'password' => $password]);
    }
}
