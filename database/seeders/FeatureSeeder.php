<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feature;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = [
            [
                'name' => 'WiFi',
                'description' => 'High-speed wireless internet connection',
                'icon' => 'wifi'
            ],
            [
                'name' => 'Air Conditioning',
                'description' => 'Climate controlled environment',
                'icon' => 'snowflake'
            ],
            [
                'name' => 'Projector',
                'description' => 'HD projector for presentations',
                'icon' => 'projector'
            ],
            [
                'name' => 'Whiteboard',
                'description' => 'Large whiteboard for brainstorming',
                'icon' => 'whiteboard'
            ],
            [
                'name' => 'Coffee Machine',
                'description' => 'Fresh coffee available',
                'icon' => 'coffee'
            ],
            [
                'name' => 'Printer',
                'description' => 'Printing and scanning facilities',
                'icon' => 'printer'
            ],
            [
                'name' => 'Phone',
                'description' => 'Landline phone available',
                'icon' => 'phone'
            ],
            [
                'name' => 'Natural Light',
                'description' => 'Large windows with natural lighting',
                'icon' => 'sun'
            ],
            [
                'name' => 'Sound System',
                'description' => 'Audio system for presentations',
                'icon' => 'speaker'
            ],
            [
                'name' => 'Parking',
                'description' => 'Dedicated parking space',
                'icon' => 'car'
            ]
        ];

        foreach ($features as $feature) {
            Feature::create($feature);
        }
    }
}
