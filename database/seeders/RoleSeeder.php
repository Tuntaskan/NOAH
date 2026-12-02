<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * The application roles, ordered from highest to lowest privilege.
     */
    private const ROLES = [
        'Superadmin',
        'Admin',
        'Agent',
        'Member',
        'User',
    ];

    /**
     * Seed the roles table.
     */
    public function run(): void
    {
        foreach (self::ROLES as $name) {
            Role::firstOrCreate(['name' => $name]);
        }
    }
}
