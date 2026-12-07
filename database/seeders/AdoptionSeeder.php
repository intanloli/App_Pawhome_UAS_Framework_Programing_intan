<?php

namespace Database\Seeders;

use App\Models\Adoption;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class AdoptionSeeder extends Seeder
{
    /**
     * Mengisi pengajuan adopsi dari database/data/adoptions.json.
     * "user_email" dan "pet_name" di JSON diubah menjadi user_id dan pet_id.
     * created_at / updated_at diisi dari JSON agar timeline terlihat realistis.
     */
    public function run(): void
    {
        Model::unguard();

        $adoptions = json_decode(file_get_contents(database_path('data/adoptions.json')), true);

        foreach ($adoptions as $row) {
            $userId = User::where('email', $row['user_email'])->value('id');
            $petId = Pet::where('name', $row['pet_name'])->value('id');

            Adoption::updateOrCreate(
                ['adoption_code' => $row['adoption_code']],
                [
                    'user_id' => $userId,
                    'pet_id' => $petId,
                    'phone' => $row['phone'],
                    'address' => $row['address'],
                    'reason' => $row['reason'],
                    'status' => $row['status'],
                    'admin_note' => $row['admin_note'],
                    'created_at' => $row['created_at'],
                    'updated_at' => $row['updated_at'],
                ]
            );
        }
    }
}
