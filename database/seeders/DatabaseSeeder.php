<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name'     => 'Admin Twinkle',
            'email'    => 'admin@twinkle.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Create regular user
        User::create([
            'name'     => 'User Cantik',
            'email'    => 'user@twinkle.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        // Create categories
        $categories = [
            'Gelang', 'Anting', 'Cincin', 'Kalung', 'Jepit Rambut', 'Aksesoris'
        ];

        $catModels = [];
        foreach ($categories as $name) {
            $catModels[$name] = Category::create(['name' => $name]);
        }

        // Create sample products
        $products = [
            [
                'name'        => 'Gelang Mutiara Pastel',
                'description' => 'Gelang cantik dengan mutiara pastel yang lembut, cocok untuk sehari-hari.',
                'price'       => 35000,
                'stock'       => 15,
                'cats'        => ['Gelang', 'Aksesoris'],
            ],
            [
                'name'        => 'Anting Mutiara Vintage',
                'description' => 'Anting gantung dengan mutiara dan charm vintage yang elegan.',
                'price'       => 28000,
                'stock'       => 20,
                'cats'        => ['Anting'],
            ],
            [
                'name'        => 'Cincin Bunga Silver',
                'description' => 'Cincin perak motif bunga yang lucu dan minimalis.',
                'price'       => 22000,
                'stock'       => 30,
                'cats'        => ['Cincin', 'Aksesoris'],
            ],
            [
                'name'        => 'Gelang Couple Bintang',
                'description' => 'Gelang pasangan dengan motif bintang, cocok untuk kado.',
                'price'       => 55000,
                'stock'       => 10,
                'cats'        => ['Gelang'],
            ],
            [
                'name'        => 'Jepit Mutiara Glitter',
                'description' => 'Jepit rambut mutiara berkilau, tampil cantik setiap hari.',
                'price'       => 18000,
                'stock'       => 25,
                'cats'        => ['Jepit Rambut', 'Aksesoris'],
            ],
        ];

        foreach ($products as $p) {
            $product = Product::create([
                'user_id'     => $admin->id,
                'name'        => $p['name'],
                'description' => $p['description'],
                'price'       => $p['price'],
                'stock'       => $p['stock'],
            ]);

            $catIds = collect($p['cats'])->map(fn($c) => $catModels[$c]->id)->toArray();
            $product->categories()->sync($catIds);
        }
    }
}
