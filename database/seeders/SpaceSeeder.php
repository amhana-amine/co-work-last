<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Space;
use App\Models\Feature;

class SpaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $spaces = [
            [
                'title' => 'Executive Meeting Room',
                'description' => 'A premium meeting room perfect for executive meetings and client presentations. Features state-of-the-art technology and elegant furnishing.',
                'price_per_hour' => 50.00,
                'capacity' => 12,
                'type' => 'meeting room',
                'is_available' => true,
                'features' => ['WiFi', 'Projector', 'Whiteboard', 'Air Conditioning', 'Sound System']
            ],
            [
                'title' => 'Creative Workspace',
                'description' => 'An open and inspiring workspace designed for creative teams. Bright, airy, and equipped with modern amenities.',
                'price_per_hour' => 25.00,
                'capacity' => 8,
                'type' => 'workspace',
                'is_available' => true,
                'features' => ['WiFi', 'Natural Light', 'Coffee Machine', 'Whiteboard']
            ],
            [
                'title' => 'Private Office',
                'description' => 'A quiet private office space ideal for focused work or small team meetings.',
                'price_per_hour' => 35.00,
                'capacity' => 4,
                'type' => 'office',
                'is_available' => true,
                'features' => ['WiFi', 'Air Conditioning', 'Phone', 'Printer']
            ],
            [
                'title' => 'Hot Desk Area',
                'description' => 'Flexible hot desk space in a vibrant co-working environment. Perfect for freelancers and remote workers.',
                'price_per_hour' => 15.00,
                'capacity' => 1,
                'type' => 'desk',
                'is_available' => true,
                'features' => ['WiFi', 'Coffee Machine', 'Natural Light']
            ],
            [
                'title' => 'Conference Hall',
                'description' => 'Large conference hall suitable for seminars, workshops, and large meetings.',
                'price_per_hour' => 80.00,
                'capacity' => 50,
                'type' => 'conference hall',
                'is_available' => true,
                'features' => ['WiFi', 'Projector', 'Sound System', 'Air Conditioning', 'Parking']
            ],
            [
                'title' => 'Quiet Study Room',
                'description' => 'A peaceful study room perfect for individual work or small study groups.',
                'price_per_hour' => 20.00,
                'capacity' => 6,
                'type' => 'study room',
                'is_available' => true,
                'features' => ['WiFi', 'Natural Light', 'Air Conditioning']
            ]
        ];

        foreach ($spaces as $spaceData) {
            $featureNames = $spaceData['features'];
            unset($spaceData['features']);

            $space = Space::create($spaceData);

            // Attach features
            $features = Feature::whereIn('name', $featureNames)->get();
            $space->features()->attach($features);
        }
    }
}
