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
        Schema::create('detail_nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_penilaian')->constrained('penilaians')->cascadeOnDelete();
            $table->foreignId('id_guru')->constrained('gurus')->restrictOnDelete();
            $table->enum('jenis_penilaian', ['Harian', 'UTS', 'UAS']);
            $table->decimal('nilai', 5, 2);
            $table->dateTime('waktu_input');
            $table->dateTime('tanggal_update')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_nilais');
    }
};
