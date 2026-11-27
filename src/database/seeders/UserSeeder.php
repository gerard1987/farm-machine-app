<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * The users for local development per email address, one for each management role.
     *
     * @var array<string, array{name: string, password: string, role: UserRole}>
     */
    private const DEVELOPMENT_USERS = [
        'admin@example.com' => [
            'name' => 'Development local admin',
            'password' => 'local_development_admin_pw',
            'role' => UserRole::Admin,
        ],
        'administrator@example.com' => [
            'name' => 'Development local administrator',
            'password' => 'local_development_administrator_pw',
            'role' => UserRole::Administrator,
        ],
    ];

    /**
     * Seed the users for local development: an admin with access to all of management,
     * and an administrator with access to the day-to-day parts of management.
     *
     * The passwords are publicly known, so the users are never seeded in production.
     * Existing users are updated by email, so the seeder can be run more than once.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('The development users are not seeded in production.');

            return;
        }

        foreach (self::DEVELOPMENT_USERS as $email => $user) {
            // The role is not mass assignable, so the attributes are force filled.
            User::firstOrNew(['email' => $email])
                ->forceFill([
                    ...$user,
                    'email_verified_at' => now(),
                ])
                ->save();
        }
    }
}
