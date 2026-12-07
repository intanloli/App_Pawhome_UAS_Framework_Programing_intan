<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Pet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PetSeeder extends Seeder
{
    /**
     * Mengisi data hewan dari database/data/pets.json.
     * Kolom "category" di JSON berisi nama jenis hewan, lalu dicari id-nya di tabel categories.
     */
    public function run(): void
    {
        Model::unguard();

        $pets = json_decode(file_get_contents(database_path('data/pets.json')), true);

        foreach ($pets as $row) {
            $categoryId = Category::where('name', $row['category'])->value('id');

            Pet::updateOrCreate(
                ['slug' => Str::slug($row['name'])],
                [
                    'category_id' => $categoryId,
                    'name' => $row['name'],
                    'breed' => $row['breed'],
                    'age' => $row['age'],
                    'gender' => $row['gender'],
                    'vaccine_status' => $row['vaccine_status'],
                    'description' => $row['description'],
                    'image' => $row['image'],
                    'status' => $row['status'],
                    'is_featured' => $row['is_featured'],
                ]
            );
        }
    }
}
