<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;
use App\Models\Canteen;

class MenuItemSeeder extends Seeder
{
    public function run()
    {
        $law = Canteen::where('slug', 'law-canteen')->first();
        $pharma = Canteen::where('slug', 'pharma-canteen')->first();
        $k = Canteen::where('slug', 'k-canteen')->first();

        $items = [
            // Indian - Law Canteen
            ['canteen_id' => $law->id, 'name' => 'Butter Chicken with Naan', 'description' => 'Rich creamy tomato-based chicken curry served with soft butter naan. A campus classic!', 'price' => 120, 'image' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=400', 'cuisine' => 'Indian', 'category' => 'Lunch', 'rating' => 4.8, 'available' => true, 'featured' => true, 'is_veg' => false],
            ['canteen_id' => $law->id, 'name' => 'Paneer Tikka Masala', 'description' => 'Grilled paneer cubes in spiced tomato gravy, served with steamed rice and roti.', 'price' => 100, 'image' => 'https://images.unsplash.com/photo-1567188040759-fb8a883dc6d8?w=400', 'cuisine' => 'Indian', 'category' => 'Lunch', 'rating' => 4.7, 'available' => true, 'featured' => true, 'is_veg' => true],
            ['canteen_id' => $law->id, 'name' => 'Masala Dosa', 'description' => 'Crispy golden dosa filled with spiced potato mixture, served with coconut chutney and sambar.', 'price' => 60, 'image' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=400', 'cuisine' => 'Indian', 'category' => 'Breakfast', 'rating' => 4.6, 'available' => true, 'featured' => false, 'is_veg' => true],
            ['canteen_id' => $law->id, 'name' => 'Chole Bhature', 'description' => 'Fluffy deep-fried bhature served with spicy chickpea curry, onions, and pickle. A hearty meal.', 'price' => 80, 'image' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=400', 'cuisine' => 'Indian', 'category' => 'Lunch', 'rating' => 4.5, 'available' => true, 'featured' => false, 'is_veg' => true],

            // Chinese - K Canteen
            ['canteen_id' => $k->id, 'name' => 'Veg Hakka Noodles', 'description' => 'Stir-fried noodles with fresh vegetables, soy sauce, and aromatic spices. A student favorite!', 'price' => 75, 'image' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=400', 'cuisine' => 'Chinese', 'category' => 'Lunch', 'rating' => 4.5, 'available' => true, 'featured' => true, 'is_veg' => true],
            ['canteen_id' => $k->id, 'name' => 'Chicken Fried Rice', 'description' => 'Wok-tossed rice with tender chicken pieces, eggs, spring onions, and soy sauce.', 'price' => 90, 'image' => 'https://images.unsplash.com/photo-1555126634-323283e090fa?w=400', 'cuisine' => 'Chinese', 'category' => 'Lunch', 'rating' => 4.7, 'available' => true, 'featured' => true, 'is_veg' => false],
            ['canteen_id' => $k->id, 'name' => 'Steam Momos (6 pcs)', 'description' => 'Soft steamed dumplings stuffed with spiced vegetables and served with red chili dipping sauce.', 'price' => 60, 'image' => 'https://images.unsplash.com/photo-1541014741259-de529411b96a?w=400', 'cuisine' => 'Chinese', 'category' => 'Snacks', 'rating' => 4.9, 'available' => true, 'featured' => true, 'is_veg' => true],
            ['canteen_id' => $k->id, 'name' => 'Manchurian Gravy', 'description' => 'Crispy vegetable balls in a tangy, spicy Manchurian sauce, best enjoyed with fried rice.', 'price' => 85, 'image' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=400', 'cuisine' => 'Chinese', 'category' => 'Lunch', 'rating' => 4.4, 'available' => true, 'featured' => false, 'is_veg' => true],
            ['canteen_id' => $k->id, 'name' => 'Chicken Chilli', 'description' => 'Juicy chicken pieces tossed with bell peppers, onions and green chillies in a spicy sauce.', 'price' => 110, 'image' => 'https://images.unsplash.com/photo-1555126634-323283e090fa?w=400', 'cuisine' => 'Chinese', 'category' => 'Dinner', 'rating' => 4.6, 'available' => true, 'featured' => false, 'is_veg' => false],

            // Mexican - Pharma Canteen
            ['canteen_id' => $pharma->id, 'name' => 'Chicken Tacos (3 pcs)', 'description' => 'Soft corn tortillas loaded with grilled chicken, fresh salsa, guacamole, and sour cream.', 'price' => 130, 'image' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=400', 'cuisine' => 'Mexican', 'category' => 'Lunch', 'rating' => 4.8, 'available' => true, 'featured' => true, 'is_veg' => false],
            ['canteen_id' => $pharma->id, 'name' => 'Bean Burrito Bowl', 'description' => 'A hearty bowl of seasoned black beans, rice, corn, pico de gallo, and chipotle sauce.', 'price' => 110, 'image' => 'https://images.unsplash.com/photo-1552332386-f8dd00dc2f85?w=400', 'cuisine' => 'Mexican', 'category' => 'Lunch', 'rating' => 4.5, 'available' => true, 'featured' => true, 'is_veg' => true],
            ['canteen_id' => $pharma->id, 'name' => 'Loaded Nachos', 'description' => 'Crispy tortilla chips topped with melted cheese, jalapenos, salsa, sour cream, and guacamole.', 'price' => 95, 'image' => 'https://images.unsplash.com/photo-1584608354936-c9e1c1a3dfac?w=400', 'cuisine' => 'Mexican', 'category' => 'Snacks', 'rating' => 4.6, 'available' => true, 'featured' => false, 'is_veg' => true],
            ['canteen_id' => $pharma->id, 'name' => 'Veggie Quesadilla', 'description' => 'Grilled flour tortillas stuffed with bell peppers, mushrooms, corn, and cheese. Served with salsa.', 'price' => 100, 'image' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=400', 'cuisine' => 'Mexican', 'category' => 'Snacks', 'rating' => 4.4, 'available' => true, 'featured' => false, 'is_veg' => true],

            // Fast Food - K Canteen
            ['canteen_id' => $k->id, 'name' => 'Classic Chicken Burger', 'description' => 'Crispy fried chicken patty with lettuce, tomato, pickles, and mayo in a toasted sesame bun.', 'price' => 100, 'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400', 'cuisine' => 'Fast Food', 'category' => 'Snacks', 'rating' => 4.7, 'available' => true, 'featured' => true, 'is_veg' => false],
            ['canteen_id' => $k->id, 'name' => 'Loaded Cheese Fries', 'description' => 'Golden crispy fries smothered in melted cheese sauce, jalapenos, and sriracha drizzle.', 'price' => 70, 'image' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=400', 'cuisine' => 'Fast Food', 'category' => 'Snacks', 'rating' => 4.5, 'available' => true, 'featured' => false, 'is_veg' => true],
            ['canteen_id' => $k->id, 'name' => 'Margherita Pizza (6 inch)', 'description' => 'Thin-crust personal pizza with tomato sauce, mozzarella cheese, and fresh basil leaves.', 'price' => 120, 'image' => 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?w=400', 'cuisine' => 'Fast Food', 'category' => 'Lunch', 'rating' => 4.6, 'available' => true, 'featured' => true, 'is_veg' => true],
            ['canteen_id' => $law->id, 'name' => 'Veg Sandwich', 'description' => 'Multigrain bread with fresh vegetables, cheese, and spiced green chutney. A quick and healthy bite.', 'price' => 50, 'image' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=400', 'cuisine' => 'Fast Food', 'category' => 'Breakfast', 'rating' => 4.2, 'available' => true, 'featured' => false, 'is_veg' => true],
            ['canteen_id' => $pharma->id, 'name' => 'Cold Coffee', 'description' => 'Chilled blended coffee with milk, ice cream, and chocolate syrup. A refreshing campus treat.', 'price' => 60, 'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400', 'cuisine' => 'Fast Food', 'category' => 'Beverages', 'rating' => 4.8, 'available' => true, 'featured' => true, 'is_veg' => true],
            ['canteen_id' => $k->id, 'name' => 'Chicken Wrap', 'description' => 'Grilled chicken with fresh veggies, cheese, and creamy sauce wrapped in a soft flour tortilla.', 'price' => 90, 'image' => 'https://images.unsplash.com/photo-1551782450-a2132b4ba21d?w=400', 'cuisine' => 'Fast Food', 'category' => 'Snacks', 'rating' => 4.5, 'available' => true, 'featured' => false, 'is_veg' => false],
        ];

        foreach ($items as $item) {
            MenuItem::create($item);
        }
    }
}