<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateUser extends Command
{
    protected $signature = 'app:create-user {email} {password} {role=client}';

    protected $description = 'Creates or updates a user (role: client, manager, admin)';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $role = (string) $this->argument('role');

        if (!in_array($role, User::ROLES, true)) {
            $this->error('Role must be one of: client, manager, admin');

            return self::FAILURE;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => Str::before($email, '@'),
                'password' => (string) $this->argument('password'),
                'role' => $role,
            ]
        );

        $this->info("User {$email} saved with role {$role}");

        return self::SUCCESS;
    }
}
