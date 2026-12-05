<?php

namespace Database\Seeders\Admin;

use App\Models\Admin;
use App\Models\Role;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Creates the first Super Admin from .env. An existing password is never overwritten.
     */
    public function run(): void
    {
        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $hasSuper = Admin::where('role_id', $superRole->id)->exists();

        ['name' => $name, 'email' => $email, 'password' => $password] = config('admin.seed');

        if (filled($email) && ($existing = Admin::where('email', $email)->first())) {
            if (! $hasSuper) {
                $existing->update(['role_id' => $superRole->id]);
            }

            return;
        }

        if (blank($email) || strlen((string) $password) < 12) {
            if (! $hasSuper) {
                $this->command?->warn('No Super Admin yet: set ADMIN_EMAIL and ADMIN_PASSWORD (12+ characters) in .env, then run db:seed.');
            }

            return;
        }

        Admin::create(['name' => $name, 'email' => $email, 'password' => $password, 'role_id' => $superRole->id]);
    }
}
