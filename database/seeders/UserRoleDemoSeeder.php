<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleDemoSeeder extends Seeder
{
    public function run(): void   
    {
        $data = [
            ['name' => 'Super Admin', 'email' => 'admin@example.com', 'role' => 'super_admin'],
            ['name' => 'Waka', 'email' => 'waka@example.com', 'role' => 'waka'],
            ['name' => 'Mitra', 'email' => 'mitra@example.com', 'role' => 'mitra'],
            ['name' => 'User', 'email' => 'user@example.com', 'role' => 'user'],
        ];

        foreach ($data as $u) {
            // Always ensure password is reset to the desired demo password
            $user = User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('admin123#'),                ]
            );

            try {
                if (! $user->hasRole($u['role'])) {
                    $user->assignRole($u['role']);
                }
            } catch (\Throwable $e) {
                // Spatie not installed/migrated yet; seeding will succeed after migrations
            }
        }
    }
}
