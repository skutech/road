<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reports = [
            [
                'user_id' => 1,
                'category_id' => 1, // Pothole
                'title' => 'Deep pothole on Main Street',
                'description' => 'A very deep pothole that is causing cars to swerve.',
                'location_address' => '123 Main St, Springfield',
                'latitude' => 14.5995,
                'longitude' => 120.9842,
                'severity' => 'high',
                'status' => 'resolved',
                'is_published' => true,
                'resolved_at' => now()->subDays(2),
            ],
            [
                'user_id' => 1,
                'category_id' => 2, // Crack
                'title' => 'Large crack near school entrance',
                'description' => 'A significant crack stretching across the lane.',
                'location_address' => '456 Oak Ave, Springfield',
                'latitude' => 14.6010,
                'longitude' => 120.9850,
                'severity' => 'medium',
                'status' => 'resolved',
                'is_published' => true,
                'resolved_at' => now()->subDays(5),
            ],
            [
                'user_id' => 1,
                'category_id' => 3, // Flooding
                'title' => 'Blocked drain causing flooding',
                'description' => 'Heavy rain has caused flooding due to a blocked storm drain.',
                'location_address' => '789 Pine Rd, Springfield',
                'latitude' => 14.5980,
                'longitude' => 120.9830,
                'severity' => 'critical',
                'status' => 'pending',
                'is_published' => true,
            ],
        ];

        foreach ($reports as $report) {
            \App\Models\Report::create($report);
        }
    }
}
