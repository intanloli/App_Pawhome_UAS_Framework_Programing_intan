<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Mengisi jenis hewan dari database/data/categories.json.
     */
    public function run(): void
    {
        // Seeder boleh mengisi kolom apa saja (tidak terhalang $fillable)
        Model::unguard();

        $categories = json_decode(file_get_contents(database_path('data/categories.json')), true);

        foreach ($categories as $row) {
            Category::updateOrCreate(
                ['slug' => Str::slug($row['name'])],
                ['name' => $row['name']]
            );
        }
    }
}
