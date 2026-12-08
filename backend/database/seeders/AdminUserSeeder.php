<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Gudang TVS',
                'email' => 'admin@tvs.co.id',
                'email_verified_at' => now(),
                'password' => 'password',
            ],
        );
    }
}
