<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@library.local')],
            [
                'name'                 => 'Administrator',
                'role'                 => 'admin',
                'password'             => Hash::make(env('ADMIN_PASSWORD', Str::random(20))),
                'must_change_password' => true,
            ]
        );

        $this->command->info('Admin user created. Set ADMIN_EMAIL and ADMIN_PASSWORD in .env before seeding.');
    }
}
