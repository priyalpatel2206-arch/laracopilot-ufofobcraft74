<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Canteen;

class CanteenSeeder extends Seeder
{
    public function run()
    {
        $canteens = [
            [
                'name' => 'Law Canteen',
                'slug' => 'law-canteen',
                'description' => 'The go-to spot for Law students with a wide variety of Indian, Chinese, and snack items. Freshly prepared meals every day with hygienic kitchen standards.',
                'location' => 'Law Block, Ground Floor, Near Main Gate',
                'image' => 'https://images.unsplash.com/photo-1567521464027-f127ff144326?w=600',
                'opening_hours' => '7:30 AM – 8:00 PM',
                'phone' => '+91 98765 43210',
                'active' => true,
            ],
            [
                'name' => 'Pharma Canteen',
                'slug' => 'pharma-canteen',
                'description' => 'Serving healthy and nutritious meals for Pharmacy and Health Science students. Special diet options and fresh juices available daily.',
                'location' => 'Pharmacy Block, Level 1, Opposite Library',
                'image' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=600',
                'opening_hours' => '8:00 AM – 7:30 PM',
                'phone' => '+91 98765 43211',
                'active' => true,
            ],
            [
                'name' => 'K Canteen',
                'slug' => 'k-canteen',
                'description' => 'The most popular canteen on campus! Known for its spicy Indian dishes, momos, and refreshing beverages. A favorite hangout for all students.',
                'location' => 'K Block, Basement, Near Sports Complex',
                'image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600',
                'opening_hours' => '7:00 AM – 9:00 PM',
                'phone' => '+91 98765 43212',
                'active' => true,
            ],
        ];

        foreach ($canteens as $canteen) {
            Canteen::create($canteen);
        }
    }
}