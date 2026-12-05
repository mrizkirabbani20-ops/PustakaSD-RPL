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
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_siswa')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('id_kelas')->constrained('kelas')->restrictOnDelete();
            $table->foreignId('id_mapel')->constrained('mata_pelajarans')->restrictOnDelete();
            $table->foreignId('id_semester')->constrained('semesters')->restrictOnDelete();
            $table->foreignId('id_tahun_ajaran')->constrained('tahun_ajarans')->restrictOnDelete();
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->timestamps();

            $table->unique(
                ['id_siswa', 'id_kelas', 'id_mapel', 'id_semester', 'id_tahun_ajaran'],
                'penilaians_unique_kombinasi'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
