<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailNilai extends Model
{
    protected $fillable = [
        'id_penilaian',
        'id_guru',
        'jenis_penilaian',
        'nilai',
        'waktu_input',
        'tanggal_update',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'decimal:2',
            'waktu_input' => 'datetime',
            'tanggal_update' => 'datetime',
        ];
    }

    public function penilaian(): BelongsTo
    {
        return $this->belongsTo(Penilaian::class, 'id_penilaian');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }
}
