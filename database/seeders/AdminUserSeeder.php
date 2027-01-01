<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (blank($email) && blank($password)) {
            return;
        }

        if (blank($email) || blank($password) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Set a valid ADMIN_EMAIL and non-empty ADMIN_PASSWORD to seed an administrator.');
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name ??= 'PsaNisit Admin';
        $admin->first_name ??= 'PsaNisit';
        $admin->last_name ??= 'Admin';
        $admin->university ??= 'Royal University of Phnom Penh (RUPP)';
        $admin->major ??= 'Administration';
        $admin->password = $password;
        $admin->email_verified_at ??= now();
        $admin->role = 'admin';
        $admin->save();
    }
}
