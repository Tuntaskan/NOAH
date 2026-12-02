<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the initial Superadmin account.
     *
     * Credentials can be overridden through the SUPERADMIN_USERNAME and
     * SUPERADMIN_PASSWORD environment variables. Always change the default
     * password outside of local development.
     */
    public function run(): void
    {
        $superadminRole = Role::where('name', 'Superadmin')->firstOrFail();

        User::firstOrCreate(
            ['username' => env('SUPERADMIN_USERNAME', 'OrcaCrownPrince')],
            [
                'role_id'  => $superadminRole->id,
                'password' => env('SUPERADMIN_PASSWORD', '12345678'),
                'status'   => 'Active',
            ]
        );
    }
}
