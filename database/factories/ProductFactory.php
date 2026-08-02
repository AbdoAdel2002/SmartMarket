<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $productsPool = [
            ['name' => 'Lipton Yellow Label Tea', 'image' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Nescafe Gold Coffee', 'image' => 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Apple iPhone 15 Pro', 'image' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Samsung Galaxy S24 Ultra', 'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Sony Wireless Headphones', 'image' => 'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Nike Air Max Sneakers', 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Organic Honey Jar', 'image' => 'https://images.unsplash.com/photo-1587049352847-81a56d773c1c?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Fresh Green Apples', 'image' => 'https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Logitech Wireless Mouse', 'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Dell XPS 15 Laptop', 'image' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Casio Digital Watch', 'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Men\'s Leather Wallet', 'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Women\'s Leather Handbag', 'image' => 'https://images.unsplash.com/photo-1584916201218-f4242ceb4809?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Ray-Ban Sunglasses', 'image' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Ceramic Coffee Mug', 'image' => 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Stainless Steel Water Bottle', 'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Classic Cotton T-Shirt', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Blue Denim Jeans', 'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Scented Candle', 'image' => 'https://images.unsplash.com/photo-1602874801007-bd458bb1b8b6?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Plant in Ceramic Pot', 'image' => 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Smart LED TV 55"', 'image' => 'https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Bluetooth Portable Speaker', 'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=800&q=80'],
        ];

        $productData = fake()->randomElement($productsPool);
        $price = fake()->randomFloat(2, 20, 500);
        $stock = fake()->numberBetween(0, 100);

        return [
            'name' => $productData['name'],
            'description' => fake()->paragraph(),
            'status' => $stock > 0 ? 'available' : 'out_of_stock',
            'admin_id' => User::factory(),
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'price' => $price,
            'compare_at_price' => fake()->boolean(40) ? $price + fake()->randomFloat(2, 5, 100) : null,
            'sku' => strtoupper(fake()->unique()->bothify('SKU-#####')),
            'stock_quantity' => $stock,
            'is_active' => true,
            'featured_image_url' => $productData['image'],
            'gallery_images' => null,
            'rating' => fake()->randomFloat(1, 2.5, 5),
        ];
    }
}
