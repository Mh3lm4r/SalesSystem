<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create additional users
        User::factory(5)->create()->each(function ($user) {
            $user->update(['password' => bcrypt('password')]);
        });

        // Create products
        Product::factory(20)->create();

        // Create customers
        Customer::factory(15)->create();

        // Create sales with items
        Sale::factory(30)->create()->each(function ($sale) {
            // Create 1-5 items per sale
            $itemCount = rand(1, 5);
            SaleItem::factory($itemCount)->create([
                'sale_id' => $sale->id,
            ]);
            
            // Calculate and update total amount
            $sale->calculateTotal();
            $sale->save();
        });
    }
}
