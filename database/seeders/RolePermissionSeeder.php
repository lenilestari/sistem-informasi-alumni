<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'super_admin',
            'user',
            'waka',
            'mitra',
        ];

        $permissions = [
            // Posts
            'posts.view',
            'posts.create',
            'posts.edit',
            'posts.delete',
            // Jobs
            'jobs.create',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        foreach ($roles as $r) {
            Role::firstOrCreate(['name' => $r]);
        }

        // Grant permissions to roles
        $waka = Role::where('name', 'waka')->first();
        if ($waka) {
            $waka->syncPermissions([
                'posts.view', 'posts.create', 'posts.edit', 'posts.delete',
            ]);
        }

        $mitra = Role::where('name', 'mitra')->first();
        if ($mitra) {
            $mitra->syncPermissions(['jobs.create']);
        }

        $user = Role::where('name', 'user')->first();
        if ($user) {
            $user->syncPermissions(['posts.view']);
        }

        // Super admin gets everything
        $super = Role::where('name', 'super_admin')->first();
        if ($super) {
            $super->syncPermissions(Permission::all());
        }
    }
}

