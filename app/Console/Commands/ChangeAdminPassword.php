<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ChangeAdminPassword extends Command
{
    protected $signature = 'admin:password {email=admin@example.com} {password?}';

    protected $description = 'Change the admin user password';

    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Admin user not found.');

            return self::FAILURE;
        }

        $password = $this->argument('password') ?: $this->secret('Enter the new password');

        if (! $password) {
            $this->error('Password cannot be empty.');

            return self::FAILURE;
        }

        $user->update(['password' => Hash::make($password)]);

        $this->info('Admin password updated successfully.');

        return self::SUCCESS;
    }
}
