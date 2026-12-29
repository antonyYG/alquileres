<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('commercial_spaces', function (Blueprint $table) {
            $table->id('cs_id');
            $table->string('cs_slug')->unique();
            $table->string('cs_code', 50);
            $table->unsignedSmallInteger('cs_floor');
            $table->enum('cs_type', [
                'STAND',
                'OFICINA',
            ]);
            $table->decimal('cs_width', 10, 2);
            $table->decimal('cs_length', 10, 2);
            $table->decimal('cs_area', 10, 2);
            $table->string('cs_image_path')->nullable();
            $table->text('cs_observations')->nullable();
            $table->enum('cs_status', [
                'DISPONIBLE',
                'ALQUILADO',
                'MANTENIMIENTO',
                'INACTIVO',
            ])->default('DISPONIBLE');
            $table->foreignId('bui_id')
                ->constrained('buildings', 'bui_id')
                ->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commercial_spaces');
    }
};
