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
        if (! Schema::hasTable('lokasi')) {
            Schema::create('lokasi', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('instansi_id')->constrained('instansi')->restrictOnDelete();
                $table->string('nama', 20);
                $table->boolean('is_gudang')->default(false);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokasi');
    }
};
