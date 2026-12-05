<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penilaian extends Model
{
    protected $fillable = [
        'id_siswa',
        'id_kelas',
        'id_mapel',
        'id_semester',
        'id_tahun_ajaran',
        'nilai_akhir',
    ];

    protected function casts(): array
    {
        return [
            'nilai_akhir' => 'decimal:2',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'id_semester');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'id_tahun_ajaran');
    }

    public function detailNilais(): HasMany
    {
        return $this->hasMany(DetailNilai::class, 'id_penilaian');
    }

    /**
     * Menghitung rata-rata per jenis komponen (Harian, UTS, UAS) terlebih dahulu,
     * lalu merata-ratakan hasilnya dan memperbarui kolom nilai_akhir.
     */
    public function hitungNilaiAkhir(): ?float
    {
        $komponenAverages = $this->detailNilais()
            ->whereIn('jenis_penilaian', ['Harian', 'UTS', 'UAS'])
            ->get()
            ->groupBy('jenis_penilaian')
            ->map(fn ($items) => (float) $items->avg('nilai'));

        if ($komponenAverages->isEmpty()) {
            $this->nilai_akhir = null;
            $this->save();

            return null;
        }

        $nilaiAkhir = round((float) $komponenAverages->avg(), 2);
        $this->nilai_akhir = $nilaiAkhir;
        $this->save();

        return $nilaiAkhir;
    }
}
