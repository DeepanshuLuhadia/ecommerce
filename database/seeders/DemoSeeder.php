<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Price;
use App\Models\PostalCode;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'mobile' => '9999999999',
                'country' => 'India',
                'type' => 'domestic_retail'
            ]
        );

        // 2. Categories
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics'],
            ['name' => 'Fashion', 'slug' => 'fashion'],
            ['name' => 'Home & Living', 'slug' => 'home-living'],
            ['name' => 'Beauty', 'slug' => 'beauty'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Stylish Products with Dummy Images
        $products = [
            [
                'name' => 'Quantum X1 Headphones',
                'description' => 'Experience pure sound with active noise cancellation and 40-hour battery life.',
                'short_description' => 'Premium Wireless Noise Cancelling Headphones',
                'category' => 'electronics',
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80',
                'mode' => 'both'
            ],
            [
                'name' => 'Minimalist Silk Dress',
                'description' => 'Elegant silk dress for evening wear. Hand-crafted with premium materials.',
                'short_description' => 'Pure Silk Evening Gown',
                'category' => 'fashion',
                'image' => 'https://images.unsplash.com/photo-1539008835279-4346938827a9?w=800&q=80',
                'mode' => 'basic'
            ],
            [
                'name' => 'Smart Home Hub Pro',
                'description' => 'Control your entire home with one touch. Integrated with AI assistants.',
                'short_description' => 'Next-Gen Smart Home Controller',
                'category' => 'electronics',
                'image' => 'https://images.unsplash.com/photo-1558002038-1055907df827?w=800&q=80',
                'mode' => 'luke'
            ],
            [
                'name' => 'Velvet Accent Chair',
                'description' => 'Add a touch of luxury to your living room with this emerald velvet chair.',
                'short_description' => 'Luxury Emerald Velvet Armchair',
                'category' => 'home-living',
                'image' => 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=800&q=80',
                'mode' => 'both'
            ],
            [
                'name' => 'Organic Glow Serum',
                'description' => 'Revitalize your skin with our 100% organic vitamin C serum.',
                'short_description' => 'Organic Vitamin C Face Serum',
                'category' => 'beauty',
                'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&q=80',
                'mode' => 'basic'
            ],
            [
                'name' => 'Titanium Sport Watch',
                'description' => 'Rugged titanium build with advanced fitness tracking and GPS.',
                'short_description' => 'Professional Grade Sports Watch',
                'category' => 'electronics',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&q=80',
                'mode' => 'both'
            ],
            // Add more for infinite scroll
            [
                'name' => 'Nordic Coffee Table',
                'description' => 'Clean lines and solid oak construction. Perfect for modern homes.',
                'short_description' => 'Solid Oak Minimalist Coffee Table',
                'category' => 'home-living',
                'image' => 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?w=800&q=80',
                'mode' => 'both'
            ],
            [
                'name' => 'Linen Summer Shirt',
                'description' => 'Breathable linen shirt for hot summer days.',
                'short_description' => '100% Pure Linen Casual Shirt',
                'category' => 'fashion',
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&q=80',
                'mode' => 'basic'
            ],
            [
                'name' => 'Ultra-Slim Laptop Pro',
                'description' => 'Powerful performance in a stunningly thin aluminum chassis.',
                'short_description' => 'Next-Gen 14" Performance Laptop',
                'category' => 'electronics',
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&q=80',
                'mode' => 'luke'
            ],
            [
                'name' => 'Ceramic Vase Set',
                'description' => 'Hand-painted ceramic vases in muted earth tones.',
                'short_description' => 'Handcrafted Earth Tone Vase Set',
                'category' => 'home-living',
                'image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?w=800&q=80',
                'mode' => 'both'
            ],
            [
                'name' => 'Matte Lipstick Collection',
                'description' => 'Long-lasting matte lipsticks in 12 vibrant shades.',
                'short_description' => 'Premium 12-Shade Matte Lipstick Set',
                'category' => 'beauty',
                'image' => 'https://images.unsplash.com/photo-1586776977607-310e9c725c37?w=800&q=80',
                'mode' => 'basic'
            ],
            [
                'name' => 'Wireless Charging Pad',
                'description' => 'Fast 15W wireless charging for all your devices.',
                'short_description' => 'Universal Fast Wireless Charger',
                'category' => 'electronics',
                'image' => 'https://images.unsplash.com/photo-1586816832793-413ad669751d?w=800&q=80',
                'mode' => 'both'
            ]
        ];

        foreach ($products as $p) {
            $category = Category::where('slug', $p['category'])->first();
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($p['name'])],
                [
                    'name' => $p['name'],
                    'description' => $p['description'],
                    'short_description' => $p['short_description'],
                    'mode' => $p['mode'],
                    'is_active' => true,
                    'main_image' => $p['image'] // Using external URL directly for demo
                ]
            );

            $product->categories()->sync([$category->id]);

            // Add Prices
            Price::updateOrCreate(
                ['product_id' => $product->id, 'type' => 'retail_domestic'],
                ['amount' => rand(1000, 50000), 'currency' => 'INR', 'moq' => 1]
            );
            Price::updateOrCreate(
                ['product_id' => $product->id, 'type' => 'bulk_domestic'],
                ['amount' => rand(800, 40000), 'currency' => 'INR', 'moq' => 10]
            );
        }

        // 4. Postal Codes
        $postalCodes = [
            ['code' => '110001', 'status' => 'active', 'message' => 'Standard delivery available', 'extra_charge' => 0],
            ['code' => '400001', 'status' => 'active', 'message' => 'Express delivery available', 'extra_charge' => 50],
            ['code' => '560001', 'status' => 'active', 'message' => 'Standard delivery available', 'extra_charge' => 0],
        ];

        foreach ($postalCodes as $pc) {
            PostalCode::updateOrCreate(['code' => $pc['code']], $pc);
        }
    }
}
