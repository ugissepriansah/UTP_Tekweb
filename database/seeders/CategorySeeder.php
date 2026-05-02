<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategori induk
        $parfum = Category::create(['name' => 'Parfum']);

        // Sub-kategori
        Category::create(['name' => 'Pria', 'parent_id' => $parfum->id]);
        Category::create(['name' => 'Wanita', 'parent_id' => $parfum->id]);
    }
}
