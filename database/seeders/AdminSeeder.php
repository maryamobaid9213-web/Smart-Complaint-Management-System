<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Ensure the canonical Super Admin exists (safe to run multiple times).
     *
     * @return void
     */
    public function run()
    {
        $email = 'admin@system.com';

        $existing = User::where('email', $email)->first();
        if ($existing !== null && $existing->isAdmin()) {
            Admin::updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Super Admin',
                    'department' => 'System',
                    'position' => 'Super Administrator',
                ]
            );

            return;
        }

        if ($existing !== null && ! $existing->isAdmin()) {
            return;
        }

        User::create([
            'name' => 'Super Admin',
            'email' => $email,
            'password' => Hash::make('admin123'),
            'user_type' => 'admin',
            'registration_number' => null,
        ]);

        Admin::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Super Admin',
                'department' => 'System',
                'position' => 'Super Administrator',
            ]
        );
    }
}
