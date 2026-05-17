<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Home Services',      'description' => 'Cleaning, deep cleaning, maintenance',          'icon' => 'home'],
            ['name' => 'Repairs',            'description' => 'Plumbing, carpentry, welding, roofing',         'icon' => 'tools'],
            ['name' => 'Electrical & Tech',  'description' => 'Wiring, CCTV, Piso WiFi, gadget repair',       'icon' => 'bolt'],
            ['name' => 'Aircon Services',    'description' => 'Aircon cleaning, installation, refrigerant',    'icon' => 'wind'],
            ['name' => 'Food & Events',      'description' => 'Catering, sound system, event setup',           'icon' => 'utensils'],
            ['name' => 'Personal Care',      'description' => 'Haircut, hair color, manicure, grooming',       'icon' => 'person'],
            ['name' => 'Transportation',     'description' => 'Lipat bahay, hauling, delivery services',       'icon' => 'truck'],
            ['name' => 'Painting',           'description' => 'House repainting, exterior, interior painting', 'icon' => 'paint'],
            ['name' => 'Gardening',          'description' => 'Lawn mowing, landscaping, tree trimming',       'icon' => 'leaf'],
            ['name' => 'Motorcycle Repair',  'description' => 'Tune-up, oil change, parts replacement',        'icon' => 'motorcycle'],
        ];

        foreach ($categories as $cat) {
            ServiceCategory::firstOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
