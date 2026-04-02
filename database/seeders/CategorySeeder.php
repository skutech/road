<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pothole',
                'description' => 'A deep hole in the road surface caused by wear or weather.',
                'icon' => 'bi bi-circle-fill',
            ],
            [
                'name' => 'Crack',
                'description' => 'A break or fissure in the road surface.',
                'icon' => 'bi bi-slash-lg',
            ],
            [
                'name' => 'Flooding',
                'description' => 'Excessive water on the roadway that impedes travel.',
                'icon' => 'bi bi-water',
            ],
            [
                'name' => 'Debris',
                'description' => 'Scattered pieces of waste or remains on the road.',
                'icon' => 'bi bi-trash',
            ],
            [
                'name' => 'Signal Issue',
                'description' => 'Problem with traffic lights or road signs.',
                'icon' => 'bi bi-traffic-light',
            ],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
