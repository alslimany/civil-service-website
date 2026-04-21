<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Permissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Permissions::all() as $permission) {
            Permission::query()->firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::query()->firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $editorRole = Role::query()->firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);
        $publisherRole = Role::query()->firstOrCreate(['name' => 'publisher', 'guard_name' => 'web']);

        $adminRole->syncPermissions([
            Permissions::MANAGE_USERS,
        ]);

        $editorRole->syncPermissions([
            Permissions::VIEW_ADMIN_DASHBOARD,
            Permissions::MANAGE_POSTS,
            Permissions::VIEW_MESSAGES,
        ]);

        $publisherRole->syncPermissions([
            Permissions::VIEW_ADMIN_DASHBOARD,
            Permissions::MANAGE_POSTS,
            Permissions::PUBLISH_POSTS,
            Permissions::MANAGE_WEBSITE,
            Permissions::VIEW_MESSAGES,
            Permissions::VIEW_ACTIVITY_LOGS,
        ]);

        $user = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $user->syncRoles([$adminRole]);
    }
}
