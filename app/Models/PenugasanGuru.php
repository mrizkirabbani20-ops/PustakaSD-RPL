<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenugasanGuru extends Model
{
    protected $fillable = [
        'id_guru',
        'id_kelas',
        'id_mapel',
        'is_guru_kelas',
    ];

    protected function casts(): array
    {
        return [
            'is_guru_kelas' => 'boolean',
        ];
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel');
    }

    /**
     * Memvalidasi hak akses guru terhadap kelas dan mata pelajaran,
     * termasuk aturan spesialisasi PJOK (guru kelas tidak otomatis berhak atas mapel PJOK).
     */
    public static function cekHakAkses(int $guruId, int $kelasId, int $mapelId): bool
    {
        $mapel = MataPelajaran::find($mapelId);

        if (! $mapel) {
            return false;
        }

        if ($mapel->is_pjok) {
            return static::where('id_guru', $guruId)
                ->where('id_kelas', $kelasId)
                ->where('id_mapel', $mapelId)
                ->exists();
        }

        return static::where('id_guru', $guruId)
            ->where('id_kelas', $kelasId)
            ->where(function ($query) use ($mapelId) {
                $query->where('id_mapel', $mapelId)
                    ->orWhere('is_guru_kelas', true);
            })
            ->exists();
    }
}
