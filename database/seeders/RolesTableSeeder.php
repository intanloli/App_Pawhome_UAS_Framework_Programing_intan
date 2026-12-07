<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesTableSeeder extends Seeder
{
    /**
     * Membuat role PawHome: admin (pengelola shelter) dan adopter (calon pengadopsi).
     */
    public function run(): void
    {
        // Bersihkan cache Spatie agar role/permission terbaca ulang
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'adopter', 'guard_name' => 'web']);
    }
}
