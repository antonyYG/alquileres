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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id('cont_id');
            $table->string('cont_slug')->unique();
            $table->string('cont_code')->unique();
            $table->foreignId('cs_id')->constrained('commercial_spaces', 'cs_id')->onDelete('cascade');
            $table->foreignId('cli_id')->constrained('clients', 'cli_id')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->date('cont_signature_date');
            $table->date('cont_start_date');
            $table->date('cont_end_date');
            $table->decimal('cont_monthly_amount', 12, 2);
            $table->decimal('cont_guarantee_amount', 12, 2);
            $table->integer('cont_payment_day');
            $table->string('cont_document_path');
            $table->text('cont_observations')->nullable();
            $table->enum('cont_status', [
                'ACTIVO',
                'CULMINADO',
                'ANULADO',
            ])->default('ACTIVO');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
