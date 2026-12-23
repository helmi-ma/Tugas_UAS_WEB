<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Kucing', 'Anjing', 'Kelinci'] as $name) {
            Category::firstOrCreate(
                ['name' => $name],
                ['description' => 'Kategori untuk berbagai jenis dan ras ' . strtolower($name) . '.']
            );
        }
    }
}
