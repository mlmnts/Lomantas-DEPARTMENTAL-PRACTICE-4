<?php

namespace Database\Seeders;

use App\Models\MuralInspection;
use App\Models\User;
use Illuminate\Database\Seeder;

class MuralInspectionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password',  
        ]);

        $rows = [
            ['MUR-001', 'Rivers of Home', 'Park', '2026-11-02', 'Good', 0, 'No visible damage.'],
            ['MUR-001', 'Rivers of Home', 'Park', '2026-11-16', 'Peeling', 55, 'Large sections peeling near the base.'],
            ['MUR-002', 'The Reading Tree', 'School', '2026-11-03', 'Faded', 19, 'Slight fading on the upper leaves.'],
            ['MUR-003', 'Market Morning', 'Public Market', '2026-11-04', 'Faded', 20, 'Colors dull from sun exposure.'],
            ['MUR-004', 'Hands of the Community', 'Community Center', '2026-11-05', 'Damaged', 8, 'Graffiti over the left hand.'],
            ['MUR-005', 'Birds Over Davao', 'Park', '2026-11-06', 'Faded', 50, 'Half the mural has lost its color.'],
            ['MUR-006', 'Our Shared Garden', 'School', '2026-11-09', 'Peeling', 12, 'Small peeling patches near the corner.'],
            ['MUR-007', 'Colors of the Coast', 'Public Market', '2026-11-10', 'Good', 0, 'In excellent condition.'],
        ];

        foreach ($rows as [$code, $name, $site, $date, $condition, $area, $notes]) {
            $admin->inspections()->create([
                'mural_code' => $code,
                'mural_name' => $name,
                'site_type' => $site,
                'inspection_date' => $date,
                'condition' => $condition,
                'affected_area_percent' => $area,
                'inspection_notes' => $notes,
                'follow_up_priority' => MuralInspection::calculatePriority($condition, $area),
            ]);
        }
    }
}