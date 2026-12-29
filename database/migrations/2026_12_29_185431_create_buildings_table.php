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
        Schema::create('buildings', function (Blueprint $table) {
            $table->id('bui_id');
            $table->string('bui_slug')->unique();
            $table->string('bui_code', 50)->unique();
            $table->string('bui_name', 150);
            $table->string('bui_address');
            $table->unsignedSmallInteger('bui_floors');
            $table->decimal('bui_service_amount', 10, 2)->default(25);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buildings');
    }
};
