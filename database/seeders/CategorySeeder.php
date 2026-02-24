<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'code' => 'ELEC', 'description' => 'Electronic devices and accessories'],
            ['name' => 'Clothing', 'code' => 'CLOT', 'description' => 'Apparel and fashion items'],
            ['name' => 'Food & Beverages', 'code' => 'FOOD', 'description' => 'Food items and drinks'],
            ['name' => 'Office Supplies', 'code' => 'OFFC', 'description' => 'Stationery and office equipment'],
            ['name' => 'Hardware', 'code' => 'HARD', 'description' => 'Tools and hardware items'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
