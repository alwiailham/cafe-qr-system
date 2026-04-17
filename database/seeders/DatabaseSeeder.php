<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@cafe.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
        
        User::create([
            'name' => 'Kasir User',
            'email' => 'kasir@cafe.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'is_active' => true,
        ]);
        
        // Create tables
        for ($i = 1; $i <= 10; $i++) {
            Table::create([
                'table_number' => (string) $i,
                'qr_code_token' => \Illuminate\Support\Str::random(64),
                'capacity' => $i <= 5 ? 4 : 6,
                'status' => 'available',
            ]);
        }
        
        // Create categories
        $categories = [
            ['name' => 'Makanan', 'slug' => 'makanan', 'sort_order' => 1],
            ['name' => 'Minuman', 'slug' => 'minuman', 'sort_order' => 2],
            ['name' => 'Snack', 'slug' => 'snack', 'sort_order' => 3],
        ];
        
        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }
        
        // Create menus
        $foodCategory = Category::where('slug', 'makanan')->first();
        $drinkCategory = Category::where('slug', 'minuman')->first();
        $snackCategory = Category::where('slug', 'snack')->first();
        
        $menus = [
            ['category_id' => $foodCategory->id, 'name' => 'Nasi Goreng', 'price' => 25000, 'sort_order' => 1],
            ['category_id' => $foodCategory->id, 'name' => 'Mie Goreng', 'price' => 20000, 'sort_order' => 2],
            ['category_id' => $foodCategory->id, 'name' => 'Ayam Goreng', 'price' => 30000, 'sort_order' => 3],
            ['category_id' => $drinkCategory->id, 'name' => 'Kopi Hitam', 'price' => 15000, 'sort_order' => 1],
            ['category_id' => $drinkCategory->id, 'name' => 'Teh Manis', 'price' => 10000, 'sort_order' => 2],
            ['category_id' => $drinkCategory->id, 'name' => 'Jus Jeruk', 'price' => 18000, 'sort_order' => 3],
            ['category_id' => $snackCategory->id, 'name' => 'Kentang Goreng', 'price' => 15000, 'sort_order' => 1],
            ['category_id' => $snackCategory->id, 'name' => 'Pisang Goreng', 'price' => 12000, 'sort_order' => 2],
        ];
        
        foreach ($menus as $menuData) {
            Menu::create(array_merge($menuData, [
                'slug' => \Illuminate\Support\Str::slug($menuData['name']),
                'description' => "Delicious {$menuData['name']}",
                'is_available' => true,
            ]));
        }
    }
}