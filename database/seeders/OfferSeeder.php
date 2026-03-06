<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Offer;

class OfferSeeder extends Seeder
{
    public function run()
    {
        $offers = [
            [
                'title' => '20% Off Your First Order!',
                'description' => 'Welcome to Campus Bites! Get an amazing 20% discount on your very first order. Use coupon code FIRST20 at checkout. Valid on all menu items across all canteens.',
                'coupon_code' => 'FIRST20',
                'discount_percentage' => 20,
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600',
                'valid_until' => '2025-12-31',
                'active' => true,
            ],
            [
                'title' => '10% Student Discount Every Monday',
                'description' => 'Beat the Monday blues with a 10% discount on all orders placed on Mondays. Show your student ID and use code CAMPUS10. Perfect for starting the week right!',
                'coupon_code' => 'CAMPUS10',
                'discount_percentage' => 10,
                'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600',
                'valid_until' => '2025-12-31',
                'active' => true,
            ],
            [
                'title' => 'Happy Hours – 15% Off 2 PM to 4 PM',
                'description' => 'Enjoy afternoon snacks at a steal! Order between 2 PM and 4 PM on weekdays and save 15% on your entire order. Use code BITES15 and satisfy those afternoon cravings.',
                'coupon_code' => 'BITES15',
                'discount_percentage' => 15,
                'image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600',
                'valid_until' => '2025-06-30',
                'active' => true,
            ],
            [
                'title' => 'Group Feast – 25% Off Orders Above ₹500',
                'description' => 'Ordering for your whole squad? Get a massive 25% discount on group orders above ₹500. Use code SAVE25 and enjoy a campus feast together!',
                'coupon_code' => 'SAVE25',
                'discount_percentage' => 25,
                'image' => 'https://images.unsplash.com/photo-1567521464027-f127ff144326?w=600',
                'valid_until' => '2025-09-30',
                'active' => true,
            ],
        ];

        foreach ($offers as $offer) {
            Offer::create($offer);
        }
    }
}