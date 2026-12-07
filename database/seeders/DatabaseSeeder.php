<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan semua seeder secara berurutan.
     * Urutan penting karena ada foreign key:
     * role -> permission -> user -> kategori -> hewan -> pengajuan adopsi.
     */
    public function run(): void
    {
        $this->call([
            RolesTableSeeder::class,
            PermissionsTableSeeder::class,
            UserTableSeeder::class,
            CategorySeeder::class,
            PetSeeder::class,
            AdoptionSeeder::class,
        ]);
    }
}
