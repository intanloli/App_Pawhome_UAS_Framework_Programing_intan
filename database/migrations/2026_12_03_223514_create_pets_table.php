<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('breed');
            $table->string('age');
            $table->enum('gender', ['Jantan', 'Betina']);
            $table->string('vaccine_status');
            $table->text('description');
            $table->string('image')->nullable();
            $table->enum('status', ['Tersedia', 'Sudah Diadopsi'])->default('Tersedia');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
