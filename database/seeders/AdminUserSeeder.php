<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed a local test administrator account.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@psanisit.edu.kh']);

        $admin->fill([
            'first_name' => 'PsaNisit',
            'last_name' => 'Admin',
            'name' => 'PsaNisit Admin',
            'university' => 'Royal University of Phnom Penh (RUPP)',
            'major' => 'Administration',
            'password' => 'password',
        ]);

        $admin->email_verified_at ??= now();
        $admin->role = 'admin';
        $admin->save();
    }
}
