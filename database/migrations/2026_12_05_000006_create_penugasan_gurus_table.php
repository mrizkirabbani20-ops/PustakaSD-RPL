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
        Schema::create('penugasan_gurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_guru')->constrained('gurus')->cascadeOnDelete();
            $table->foreignId('id_kelas')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('id_mapel')->constrained('mata_pelajarans')->cascadeOnDelete();
            $table->boolean('is_guru_kelas')->default(false);
            $table->timestamps();

            $table->unique(['id_guru', 'id_kelas', 'id_mapel'], 'penugasan_gurus_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penugasan_gurus');
    }
};
