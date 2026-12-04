<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $product_categories = ['Electronics', 'Fashions', 'Books', 'Home & Kitchen', 'Sports & Outdoors'];

        foreach ($product_categories as $category) {
            // Check if exists before inserting
            if (DB::table('product_categories')->where('name', $category)->exists()) {
                continue;
            }
            DB::table('product_categories')->insert([
                'name' => $category . ' Products',
                'slug' => Str::slug($category),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Create 10 products for each category
        $products_of_electronics = [
            ['name' => 'Smartphone', 'category_id' => 1,'price' => 699.99, 'stock' => 50, 'image' => 'smartphone.jpg', 'slug' => Str::slug('Smartphone'), 'description' => 'A high-end smartphone with a sleek design and powerful features.'],
            ['name' => 'Laptop', 'category_id' => 1,'price' => 1299.99, 'stock' => 30, 'image' => 'laptop.jpg', 'slug' => Str::slug('Laptop'), 'description' => 'A powerful laptop for work and entertainment.'],
            ['name' => 'Headphones', 'category_id' => 1,'price' => 199.99, 'stock' => 100, 'image' => 'headphones.jpg', 'slug' => Str::slug('Headphones'), 'description' => 'High-quality headphones for an immersive audio experience.'],
            ['name' => 'Smartwatch', 'category_id' => 1,'price' => 299.99, 'stock' => 75, 'image' => 'smartwatch.jpg', 'slug' => Str::slug('Smartwatch'), 'description' => 'A stylish smartwatch with fitness tracking features.'],
            ['name' => 'Tablet', 'category_id' => 1,'price' => 499.99, 'stock' => 40, 'image' => 'tablet.jpg', 'slug' => Str::slug('Tablet'), 'description' => 'A versatile tablet for work and play.'],
            ['name' => 'Camera', 'category_id' => 1,'price' => 899.99, 'stock' => 20, 'image' => 'camera.jpg', 'slug' => Str::slug('Camera'), 'description' => 'A high-resolution camera for capturing stunning photos and videos.'],
            ['name' => 'Bluetooth Speaker', 'category_id' => 1,'price' => 149.99, 'stock' => 60, 'image' => 'bluetooth_speaker.jpg', 'slug' => Str::slug('Bluetooth Speaker'), 'description' => 'A portable Bluetooth speaker with excellent sound quality.'],
            ['name' => 'Gaming Console', 'category_id' => 1,'price' => 399.99, 'stock' => 25, 'image' => 'gaming_console.jpg', 'slug' => Str::slug('Gaming Console'), 'description' => 'A popular gaming console for an immersive gaming experience.'],
            ['name' => 'Wireless Mouse', 'category_id' => 1,'price' => 49.99, 'stock' => 80, 'image' => 'wireless_mouse.jpg', 'slug' => Str::slug('Wireless Mouse'), 'description' => 'A comfortable wireless mouse for everyday use.'],
            ['name' => 'External Hard Drive', 'category_id' => 1,'price' => 129.99, 'stock' => 35, 'image' => 'external_hard_drive.jpg', 'slug' => Str::slug('External Hard Drive'), 'description' => "A reliable external hard drive for storing your important files."],
        ];

        $products_of_fashions = [
            ['name' => 'T-Shirt', 'category_id' => 2,'price' => 19.99, 'stock' => 100, 'image' => 'tshirt.jpg', 'slug' => Str::slug('T-Shirt'), 'description' => 'A comfortable cotton t-shirt available in various colors.'],
            ['name' => 'Jeans', 'category_id' => 2,'price' => 49.99, 'stock' => 80, 'image' => 'jeans.jpg', 'slug' => Str::slug('Jeans'), 'description' => 'Stylish denim jeans with a perfect fit.'],
            ['name' => 'Jacket', 'category_id' => 2,'price' => 89.99, 'stock' => 60, 'image' => 'jacket.jpg', 'slug' => Str::slug('Jacket'), 'description' => 'A warm and fashionable jacket for cold weather.'],
            ['name' => 'Sneakers', 'category_id' => 2,'price' => 79.99, 'stock' => 90, 'image' => 'sneakers.jpg', 'slug' => Str::slug('Sneakers'), 'description' => "Comfortable sneakers for everyday wear and sports activities."],
            ['name' => 'Dress', 'category_id' => 2,'price' => 59.99, 'stock' => 70, 'image' => 'dress.jpg', 'slug' => Str::slug('Dress'), 'description' => "A stylish dress suitable for various occasions."],
            ['name' => 'Hat', 'category_id' => 2,'price' => 29.99, 'stock' => 50, 'image' => 'hat.jpg', 'slug' => Str::slug('Hat'), 'description' => "A fashionable hat to complement your outfit."],
            ['name' => 'Scarf', 'category_id' => 2,'price' => 24.99, 'stock' => 40, 'image' => 'scarf.jpg', 'slug' => Str::slug('Scarf'), 'description' => "A cozy scarf to keep you warm during winter."],
            ['name' => 'Belt', 'category_id' => 2,'price' => 34.99, 'stock' => 30, 'image' => 'belt.jpg', 'slug' => Str::slug('Belt'), 'description' => "A stylish belt to enhance your outfit."],
            ['name' => 'Sunglasses', 'category_id' => 2,'price' => 49.99, 'stock' => 20, 'image' => 'sunglasses.jpg', 'slug' => Str::slug('Sunglasses'), 'description' => "Trendy sunglasses to protect your eyes from the sun."],
            ['name' => 'Watch', 'category_id' => 2,'price' => 199.99, 'stock' => 15, 'image' => 'watch.jpg', 'slug' => Str::slug('Watch'), 'description' => "A stylish watch to keep track of time and elevate your look."],
        ];

        $products_of_books = [
            ['name' => 'The Great Gatsby', 'category_id' => 3,'price' => 14.99, 'stock' => 100, 'image' => 'great_gatsby.jpg', 'slug' => Str::slug('The Great Gatsby'), 'description' => "A classic novel by F. Scott Fitzgerald."],
            ['name' => 'To Kill a Mockingbird', 'category_id' => 3,'price' => 12.99, 'stock' => 80, 'image' => 'to_kill_a_mockingbird.jpg', 'slug' => Str::slug('To Kill a Mockingbird'), 'description' => "A powerful novel by Harper Lee."],
            ['name' => '1984', 'category_id' => 3,'price' => 15.99, 'stock' => 60, 'image' => '1984.jpg', 'slug' => Str::slug('1984'), 'description' => "A dystopian novel by George Orwell."],
            ['name' => 'Pride and Prejudice', 'category_id' => 3,'price' => 11.99, 'stock' => 90, 'image' => 'pride_and_prejudice.jpg', 'slug' => Str::slug('Pride and Prejudice'), 'description' => "A romantic novel by Jane Austen."],
            ['name' => "Harry Potter and the Sorcerer's Stone", 'category_id' => 3,'price' => 19.99, 'stock' => 70, 'image' => 'harry_potter.jpg', 'slug' => Str::slug("Harry Potter and the Sorcerer's Stone"), 'description' => "The first book in the Harry Potter series by J.K. Rowling."],
            ['name' => "The Hobbit", 'category_id' => 3,'price' => 13.99, 'stock' => 50, 'image' => 'the_hobbit.jpg', 'slug' => Str::slug("The Hobbit"), 'description' => "A fantasy novel by J.R.R. Tolkien."],
            ['name' => "The Catcher in the Rye", 'category_id' => 3,'price' => 10.99, 'stock' => 40, 'image' => 'catcher_in_the_rye.jpg', 'slug' => Str::slug("The Catcher in the Rye"), 'description' => "A coming-of-age novel by J.D. Salinger."],
            ['name' => "The Lord of the Rings", 'category_id' => 3,'price' => 29.99, 'stock' => 30, 'image' => 'lord_of_the_rings.jpg', 'slug' => Str::slug("The Lord of the Rings"), 'description' => "An epic fantasy novel by J.R.R. Tolkien."],
            ['name' => "The Chronicles of Narnia", 'category_id' => 3,'price' => 24.99, 'stock' => 20, 'image' => 'chronicles_of_narnia.jpg', 'slug' => Str::slug("The Chronicles of Narnia"), 'description' => "A series of fantasy novels by C.S. Lewis."],
            ['name' => "The Da Vinci Code", 'category_id' => 3,'price' => 16.99, 'stock' => 10, 'image' => 'da_vinci_code.jpg', 'slug' => Str::slug("The Da Vinci Code"), 'description' => "A mystery thriller novel by Dan Brown."],
        ];

        $products_of_home_kitchen = [
            ['name' => 'Blender', 'category_id' => 4,'price' => 49.99, 'stock' => 100, 'image' => 'blender.jpg', 'slug' => Str::slug('Blender'), 'description' => "A powerful blender for smoothies and food preparation."],
            ['name' => 'Coffee Maker', 'category_id' => 4,'price' => 79.99, 'stock' => 80, 'image' => 'coffee_maker.jpg', 'slug' => Str::slug('Coffee Maker'), 'description' => "A convenient coffee maker for brewing fresh coffee."],
            ['name' => 'Toaster', 'category_id' => 4,'price' => 29.99, 'stock' => 60, 'image' => 'toaster.jpg', 'slug' => Str::slug('Toaster'), 'description' => "A compact toaster for perfectly toasted bread."],
            ['name' => 'Microwave Oven', 'category_id' => 4,'price' => 99.99, 'stock' => 90, 'image' => 'microwave_oven.jpg', 'slug' => Str::slug('Microwave Oven'), 'description' => "A versatile microwave oven for quick cooking."],
            ['name' => 'Air Fryer', 'category_id' => 4,'price' => 129.99, 'stock' => 70, 'image' => 'air_fryer.jpg', 'slug' => Str::slug('Air Fryer'), 'description' => "A healthy air fryer for crispy and delicious meals."],
            ['name' => "Rice Cooker", 'category_id' => 4,'price' => 59.99, 'stock' => 50, 'image' => 'rice_cooker.jpg', 'slug' => Str::slug("Rice Cooker"), 'description' => "A convenient rice cooker for perfectly cooked rice."],
            ['name' => "Electric Kettle", 'category_id' => 4,'price' => 39.99, 'stock' => 40, 'image' => 'electric_kettle.jpg', 'slug' => Str::slug("Electric Kettle"), 'description' => "A fast electric kettle for boiling water."],
            ['name' => "Food Processor", 'category_id' => 4,'price' => 149.99, 'stock' => 30, 'image' => 'food_processor.jpg', 'slug' => Str::slug("Food Processor"), 'description' => "A versatile food processor for chopping, slicing, and mixing."],
            ['name' => "Stand Mixer", 'category_id' => 4,'price' => 199.99, 'stock' => 20, 'image' => 'stand_mixer.jpg', 'slug' => Str::slug("Stand Mixer"), 'description' => "A powerful stand mixer for baking and cooking."],
            ['name' => "Slow Cooker", 'category_id' => 4,'price' => 89.99, 'stock' => 10, 'image' => 'slow_cooker.jpg', 'slug' => Str::slug("Slow Cooker"), 'description' => "A convenient slow cooker for preparing delicious meals."],
        ];

        $products_of_sports_outdoors = [
            ['name' => 'Tennis Racket', 'category_id' => 5,'price' => 79.99, 'stock' => 100, 'image' => 'tennis_racket.jpg', 'slug' => Str::slug('Tennis Racket'), 'description' => "A high-quality tennis racket for players of all levels."],
            ['name' => 'Basketball', 'category_id' => 5,'price' => 29.99, 'stock' => 80, 'image' => 'basketball.jpg', 'slug' => Str::slug('Basketball'), 'description' => "A durable basketball for indoor and outdoor play."],
            ['name' => 'Soccer Ball', 'category_id' => 5,'price' => 24.99, 'stock' => 60, 'image' => 'soccer_ball.jpg', 'slug' => Str::slug('Soccer Ball'), 'description' => "A high-quality soccer ball for training and matches."],
            ['name' => 'Yoga Mat', 'category_id' => 5,'price' => 39.99, 'stock' => 90, 'image' => 'yoga_mat.jpg', 'slug' => Str::slug('Yoga Mat'), 'description' => "A comfortable yoga mat for practicing yoga and fitness exercises."],
            ['name' => "Dumbbell Set", 'category_id' => 5,'price' => 99.99, 'stock' => 70, 'image' => 'dumbbell_set.jpg', 'slug' => Str::slug("Dumbbell Set"), 'description' => "A versatile dumbbell set for strength training and workouts."],
            ['name' => "Running Shoes", 'category_id' => 5,'price' => 89.99, 'stock' => 50, 'image' => 'running_shoes.jpg', 'slug' => Str::slug("Running Shoes"), 'description' => "Comfortable running shoes for jogging and running activities."],
            ['name' => "Fitness Tracker", 'category_id' => 5,'price' => 129.99, 'stock' => 40, 'image' => 'fitness_tracker.jpg', 'slug' => Str::slug("Fitness Tracker"), 'description' => "A wearable fitness tracker to monitor your health and activity levels."],
            ['name' => "Camping Tent", 'category_id' => 5,'price' => 149.99, 'stock' => 30, 'image' => 'camping_tent.jpg', 'slug' => Str::slug("Camping Tent"), 'description' => "A durable camping tent for outdoor adventures and camping trips."],
            ['name' => "Hiking Backpack", 'category_id' => 5,'price' => 79.99, 'stock' => 20, 'image' => 'hiking_backpack.jpg', 'slug' => Str::slug("Hiking Backpack"), 'description' => "A spacious hiking backpack for carrying your essentials during outdoor activities."],
            ['name' => "Golf Club Set", 'category_id' => 5,'price' => 299.99, 'stock' => 10, 'image' => 'golf_club_set.jpg', 'slug' => Str::slug("Golf Club Set"), 'description' => "A complete golf club set for golf enthusiasts and players."],
        ];

        // Merge all products into a single array
        $products = array_merge(
            $products_of_electronics,
            $products_of_fashions,
            $products_of_books,
            $products_of_home_kitchen,
            $products_of_sports_outdoors
        );

        foreach ($products as $product) {
            // Check if the product already exists in the database before inserting
            if (DB::table('products')->where('name', $product['name'])->exists()) {
                continue;
            }
            DB::table('products')->insert([
                'name' => $product['name'],
                'product_category_id' => $product['category_id'],
                'price' => $product['price'],
                'stock' => rand(1, 100),
                'image' => 'default.jpg',
                'slug' => $product['slug'],
                'description' => $product['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
