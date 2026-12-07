<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->unsignedBigInteger('adoption_fee')->default(0)->after('status');
            $table->string('location')->default('Shelter PawHome')->after('adoption_fee');
            $table->string('health_info')->nullable()->after('location');
            $table->string('whatsapp')->nullable()->after('health_info');
            $table->unsignedInteger('views_count')->default(0)->after('whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->dropColumn(['adoption_fee', 'location', 'health_info', 'whatsapp', 'views_count']);
        });
    }
};
