<?php

namespace Database\Seeders;

use App\Models\Access;
use Illuminate\Database\Seeder;

class AccessSeeder extends Seeder
{
    /**
     * The clearance levels keyed by name, from lowest to highest priority.
     *
     * Only Public and Secret are provisioned at this stage. Further levels
     * will be added once the system foundation is complete.
     */
    private const ACCESSES = [
        'Public' => 'Information cleared for everyone.',
        'Secret' => 'Information limited to authorized personnel only.',
    ];

    /**
     * Seed the accesses table.
     */
    public function run(): void
    {
        $priority = 1;

        foreach (self::ACCESSES as $name => $description) {
            Access::updateOrCreate(
                ['name' => $name],
                ['priority' => $priority, 'description' => $description]
            );

            $priority++;
        }
    }
}
