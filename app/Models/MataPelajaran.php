<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'is_pjok',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_pjok' => 'boolean',
        ];
    }

    public function penugasanGurus(): HasMany
    {
        return $this->hasMany(PenugasanGuru::class, 'id_mapel');
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'id_mapel');
    }
}
