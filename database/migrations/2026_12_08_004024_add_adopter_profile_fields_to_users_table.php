<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 25)->nullable()->after('email');
            $table->string('nik', 20)->nullable()->after('phone');
            $table->string('occupation', 100)->nullable()->after('nik');
            $table->string('housing_type', 100)->nullable()->after('occupation');
            $table->string('pet_experience', 100)->nullable()->after('housing_type');
            $table->text('address')->nullable()->after('pet_experience');
            $table->string('avatar')->nullable()->after('address');
            $table->string('ktp_image')->nullable()->after('avatar');
            $table->boolean('is_verified_adopter')->default(false)->after('ktp_image');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'nik',
                'occupation',
                'housing_type',
                'pet_experience',
                'address',
                'avatar',
                'ktp_image',
                'is_verified_adopter',
            ]);
        });
    }
};
