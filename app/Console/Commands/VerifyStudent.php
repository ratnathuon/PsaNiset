<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('students:verify {email : The student account email address}')]
#[Description('Mark a student account as verified after manual review')]
class VerifyStudent extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $user = User::query()
            ->where('email', Str::lower((string) $this->argument('email')))
            ->first();

        if ($user === null) {
            $this->error('No account was found with that email address.');

            return self::FAILURE;
        }

        if ($user->student_verified_at !== null) {
            $this->info('This student account is already verified.');

            return self::SUCCESS;
        }

        $user->forceFill(['student_verified_at' => now()])->save();

        $this->info("Student account for {$user->name} is verified and can publish listings.");

        return self::SUCCESS;
    }
}
