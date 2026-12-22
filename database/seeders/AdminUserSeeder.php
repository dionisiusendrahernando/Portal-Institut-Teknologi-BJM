<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('portal.admin.email');
        $password = config('portal.admin.password');

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! is_string($password) || $password === '') {
            throw new InvalidArgumentException('Set ADMIN_EMAIL to a valid email address and ADMIN_PASSWORD to a non-empty secret before running the database seeder.');
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator',
                'role' => 'admin',
                'password' => $password,
                'email_verified_at' => now(),
            ],
        );
    }
}
