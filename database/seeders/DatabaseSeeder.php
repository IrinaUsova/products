<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $categories = Category::factory(1)->create();
        $user = User::factory()->create();
        $products = Product::factory(2)
            ->has(ProductCategory::factory()->count(3), 'categoryIds')
            ->create();
        $transactions = Transaction::factory(10)->create();
        User::factory(2);

    }
}
