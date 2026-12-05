<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Guru extends Model
{
    protected $fillable = [
        'nama',
        'nip_nuptk',
        'jenis_kelamin',
        'alamat',
        'no_telepon',
        'status',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id_guru');
    }

    public function penugasanGurus(): HasMany
    {
        return $this->hasMany(PenugasanGuru::class, 'id_guru');
    }

    public function detailNilais(): HasMany
    {
        return $this->hasMany(DetailNilai::class, 'id_guru');
    }
}
