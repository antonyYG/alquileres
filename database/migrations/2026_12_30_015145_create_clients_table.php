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
        Schema::create('clients', function (Blueprint $table) {
            $table->id('cli_id');
            $table->string('cli_full_name');
            $table->char('cli_dni',8)->unique();
            $table->char('cli_phone',9)->unique();
            $table->string('cli_departament');
            $table->string('cli_province');
            $table->string('cli_district');
            $table->string('cli_address');
            $table->string('cli_file_dni')->nullable();
            $table->string('cli_slug')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
