<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $roles = ['admin', 'user', 'dealer', 'moderator'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Create default admin user if not exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@davetlink.tr'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'), // Change this in production!
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('admin');

        // Create default dealer user if not exists
        $dealer = User::firstOrCreate(
            ['email' => 'bayi@davetlink.tr'],
            [
                'name' => 'Demo Bayii',
                'password' => Hash::make('password'), // Change this in production!
                'email_verified_at' => now(),
            ]
        );

        $dealer->assignRole('dealer');
    }
}
