<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Parfum;
use App\Models\Category;

class ParfumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil kategori Pria dan Wanita
        $pria = Category::where('name', 'Pria')->first();
        $wanita = Category::where('name', 'Wanita')->first();

        // Produk untuk Pria
        Parfum::create([
            'nama' => 'Axe Dark Temptation',
            'deskripsi' => 'Parfum pria dengan aroma gelap dan menggoda.',
            'harga' => 150000,
            'gambar' => null,
            'category_id' => $pria->id,
        ]);

        Parfum::create([
            'nama' => 'Hugo Boss Bottled',
            'deskripsi' => 'Parfum klasik untuk pria modern.',
            'harga' => 250000,
            'gambar' => null,
            'category_id' => $pria->id,
        ]);

        // Produk untuk Wanita
        Parfum::create([
            'nama' => 'Chanel No. 5',
            'deskripsi' => 'Parfum legendaris untuk wanita elegan.',
            'harga' => 500000,
            'gambar' => null,
            'category_id' => $wanita->id,
        ]);

        Parfum::create([
            'nama' => 'Dior J\'adore',
            'deskripsi' => 'Parfum floral yang romantis.',
            'harga' => 450000,
            'gambar' => null,
            'category_id' => $wanita->id,
        ]);
    }
}