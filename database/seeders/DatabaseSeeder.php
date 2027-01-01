<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'sokha.chan@rupp.edu.kh'],
            [
                'first_name' => 'Sokha',
                'last_name' => 'Chan',
                'name' => 'Sokha Chan',
                'university' => 'Royal University of Phnom Penh (RUPP)',
                'major' => 'Computer Science',
                'email_verified_at' => now(),
                'password' => 'password',
            ],
        );

        $this->call(AdminUserSeeder::class);
    }
}
