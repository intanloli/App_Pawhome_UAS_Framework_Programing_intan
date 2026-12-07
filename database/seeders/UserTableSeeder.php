<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    public function run(): void
    {
        $json = File::get(database_path('data/users.json'));
        $users = json_decode($json, true);

        foreach ($users as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make($item['password']),
                ]
            );

            if (!empty($item['role'])) {
                $user->syncRoles([$item['role']]);
            }
        }
    }
}
