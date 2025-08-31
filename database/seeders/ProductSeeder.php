<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder {
    public function run(): void {
        DB::table('products')->delete();
        DB::table('products')->insert([
            ['name' => 'Burger',        'price' => 149.00, 'image_url' => 'https://images.unsplash.com/photo-1599785209707-22b74f8a0e57?auto=format&fit=crop&w=300&q=80', 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Fries',         'price' =>  59.00, 'image_url' => 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?auto=format&fit=crop&w=300&q=80', 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Cola',          'price' =>  39.00, 'image_url' => 'https://images.unsplash.com/photo-1608553167285-dbd5a6f44f11?auto=format&fit=crop&w=300&q=80', 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Pizza',         'price' => 249.00, 'image_url' => 'https://images.unsplash.com/photo-1601924582975-569b18e7d0a5?auto=format&fit=crop&w=300&q=80', 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Pasta',         'price' => 199.00, 'image_url' => 'https://images.unsplash.com/photo-1603133872874-b9a32c229198?auto=format&fit=crop&w=300&q=80', 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Sandwich',      'price' => 129.00, 'image_url' => 'https://images.unsplash.com/photo-1598514982653-9fa4f84a172e?auto=format&fit=crop&w=300&q=80', 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Salad',         'price' =>  99.00, 'image_url' => 'https://images.unsplash.com/photo-1572441710615-4ff26919f50b?auto=format&fit=crop&w=300&q=80', 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Taco',          'price' => 119.00, 'image_url' => 'https://images.unsplash.com/photo-1601050695404-0626ce8b86a6?auto=format&fit=crop&w=300&q=80', 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Chicken Wings', 'price' => 179.00, 'image_url' => 'https://images.unsplash.com/photo-1627308595229-7830a5c91f9f?auto=format&fit=crop&w=300&q=80', 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Ice Cream',     'price' =>  79.00, 'image_url' => 'https://images.unsplash.com/photo-1600681619843-34c0b3fbd072?auto=format&fit=crop&w=300&q=80', 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
