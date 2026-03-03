<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Beverages',
            'Snacks',
            'Electronics',
            'Stationery',
            'Personal Care',
            'Household Items'
        ];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}