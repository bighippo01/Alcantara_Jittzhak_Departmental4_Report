<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\MuralInspection;

class MuralInspectionSeeder extends Seeder
{
    public function run(): void
    {
        // Find the admin account
        $admin = User::where('email', 'admin@gmail.com')->first();

        if (!$admin) {
            return;
        }

        $inspections = [
            [
                'mural_code' => 'MUR-001',
                'mural_name' => 'Rivers of Home',
                'site_type' => 'Park',
                'inspection_date' => '2026-11-02',
                'condition' => 'Good',
                'affected_area_percent' => 0,
                'follow_up_priority' => 'Routine',
                'inspection_notes' => 'The mural is in good condition. Colors are bright and no visible damage was found.',
            ],
            [
                'mural_code' => 'MUR-001',
                'mural_name' => 'Rivers of Home',
                'site_type' => 'Park',
                'inspection_date' => '2026-11-16',
                'condition' => 'Peeling',
                'affected_area_percent' => 55,
                'follow_up_priority' => 'Urgent',
                'inspection_notes' => 'Large sections of paint are peeling. Immediate restoration is recommended.',
            ],
            [
                'mural_code' => 'MUR-002',
                'mural_name' => 'The Reading Tree',
                'site_type' => 'School',
                'inspection_date' => '2026-11-03',
                'condition' => 'Faded',
                'affected_area_percent' => 19,
                'follow_up_priority' => 'Routine',
                'inspection_notes' => 'Some colors have faded due to sunlight exposure. The mural remains generally presentable.',
            ],
            [
                'mural_code' => 'MUR-003',
                'mural_name' => 'Market Morning',
                'site_type' => 'Public Market',
                'inspection_date' => '2026-11-04',
                'condition' => 'Faded',
                'affected_area_percent' => 20,
                'follow_up_priority' => 'Scheduled',
                'inspection_notes' => 'Noticeable fading is present in several sections. Repainting should be scheduled.',
            ],
            [
                'mural_code' => 'MUR-004',
                'mural_name' => 'Hands of the Community',
                'site_type' => 'Community Center',
                'inspection_date' => '2026-11-05',
                'condition' => 'Damaged',
                'affected_area_percent' => 8,
                'follow_up_priority' => 'Urgent',
                'inspection_notes' => 'The mural has visible surface damage and cracks. Immediate repair is needed.',
            ],
            [
                'mural_code' => 'MUR-005',
                'mural_name' => 'Birds Over Davao',
                'site_type' => 'Park',
                'inspection_date' => '2026-11-06',
                'condition' => 'Faded',
                'affected_area_percent' => 50,
                'follow_up_priority' => 'Urgent',
                'inspection_notes' => 'Half of the painted area has faded significantly. Restoration should be prioritized.',
            ],
            [
                'mural_code' => 'MUR-006',
                'mural_name' => 'Our Shared Garden',
                'site_type' => 'School',
                'inspection_date' => '2026-11-09',
                'condition' => 'Peeling',
                'affected_area_percent' => 12,
                'follow_up_priority' => 'Scheduled',
                'inspection_notes' => 'Small sections of paint are peeling. Repairs should be scheduled to prevent further deterioration.',
            ],
            [
                'mural_code' => 'MUR-007',
                'mural_name' => 'Colors of the Coast',
                'site_type' => 'Public Market',
                'inspection_date' => '2026-11-10',
                'condition' => 'Good',
                'affected_area_percent' => 0,
                'follow_up_priority' => 'Routine',
                'inspection_notes' => 'The mural is well maintained with no visible peeling, fading, or damage.',
            ],
        ];

        foreach ($inspections as $inspection) {
            MuralInspection::updateOrCreate(
                [
                    'mural_code' => $inspection['mural_code'],
                    'inspection_date' => $inspection['inspection_date'],
                ],
                array_merge($inspection, [
                    'user_id' => $admin->id,
                ])
            );
        }
    }
}

