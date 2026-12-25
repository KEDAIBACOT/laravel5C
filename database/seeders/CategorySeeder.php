<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /** Lima kategori bawaan sesuai rancangan P01. */
    public function run(): void
    {
        foreach (['Elektronik', 'Fashion', 'Buku', 'Furnitur', 'Lainnya'] as $name) {
            Category::firstOrCreate(['slug' => strtolower($name)], ['name' => $name]);
        }
    }
}
