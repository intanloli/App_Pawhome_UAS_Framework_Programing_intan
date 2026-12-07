<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Membuat permission PawHome lalu membagikannya ke role.
     * Harus dijalankan SETELAH RolesTableSeeder.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'categories.manage',   // kelola jenis hewan
            'pets.manage',         // tambah / ubah / hapus data hewan
            'adoptions.manage',    // verifikasi pengajuan adopsi
            'adoptions.apply',     // mengajukan adopsi
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        // Admin boleh semuanya
        Role::findByName('admin', 'web')->syncPermissions(Permission::all());

        // Adopter hanya boleh mengajukan adopsi
        Role::findByName('adopter', 'web')->syncPermissions(['adoptions.apply']);
    }
}
