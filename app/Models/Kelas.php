<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
    ];

    protected function casts(): array
    {
        return [
            'tingkat' => 'integer',
        ];
    }

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class, 'id_kelas');
    }

    public function penugasanGurus(): HasMany
    {
        return $this->hasMany(PenugasanGuru::class, 'id_kelas');
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'id_kelas');
    }
}
