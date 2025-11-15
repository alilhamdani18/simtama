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
        Schema::create('laporan_tamu', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('santri_id')->constrained('santri')->onDelete('cascade');
            $table->foreignId('wali_santri_id')->constrained('wali_santri')->onDelete('cascade');
            $table->string('note')->nullable();
            $table->string('image')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_tamu');
    }
};
