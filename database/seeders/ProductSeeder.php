<?php
namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Beverages
            ['product_name' => 'Coca Cola 500ml', 'category' => 'Beverages', 'price' => 1.50, 'quantity_in_stock' => 100],
            ['product_name' => 'Mineral Water 1L', 'category' => 'Beverages', 'price' => 0.80, 'quantity_in_stock' => 150],
            ['product_name' => 'Orange Juice 250ml', 'category' => 'Beverages', 'price' => 2.00, 'quantity_in_stock' => 80],
            
            // Snacks
            ['product_name' => 'Potato Chips', 'category' => 'Snacks', 'price' => 2.50, 'quantity_in_stock' => 60],
            ['product_name' => 'Chocolate Bar', 'category' => 'Snacks', 'price' => 1.20, 'quantity_in_stock' => 120],
            ['product_name' => 'Peanuts Pack', 'category' => 'Snacks', 'price' => 1.80, 'quantity_in_stock' => 75],
            
            // Electronics
            ['product_name' => 'AA Batteries (4pk)', 'category' => 'Electronics', 'price' => 5.00, 'quantity_in_stock' => 40],
            ['product_name' => 'USB Cable', 'category' => 'Electronics', 'price' => 8.00, 'quantity_in_stock' => 30],
            
            // Stationery
            ['product_name' => 'Blue Pen', 'category' => 'Stationery', 'price' => 0.50, 'quantity_in_stock' => 200],
            ['product_name' => 'Notebook A4', 'category' => 'Stationery', 'price' => 3.00, 'quantity_in_stock' => 50],
            ['product_name' => 'Pencil Set', 'category' => 'Stationery', 'price' => 2.50, 'quantity_in_stock' => 45],
            
            // Personal Care
            ['product_name' => 'Hand Soap', 'category' => 'Personal Care', 'price' => 3.50, 'quantity_in_stock' => 65],
            ['product_name' => 'Toothpaste', 'category' => 'Personal Care', 'price' => 4.00, 'quantity_in_stock' => 55],
            
            // Household Items
            ['product_name' => 'Dish Soap', 'category' => 'Household Items', 'price' => 2.80, 'quantity_in_stock' => 70],
            ['product_name' => 'Trash Bags (10pk)', 'category' => 'Household Items', 'price' => 4.50, 'quantity_in_stock' => 35],
        ];

        foreach ($products as $product) {
            $category = Category::where('name', $product['category'])->first();
            
            Product::create([
                'product_name' => $product['product_name'],
                'category_id' => $category->id,
                'price' => $product['price'],
                'quantity_in_stock' => $product['quantity_in_stock']
            ]);
        }
    }
}