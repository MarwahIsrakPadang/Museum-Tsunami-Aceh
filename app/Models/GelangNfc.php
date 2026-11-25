<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GelangNfc extends Model
{
    use HasFactory;

    protected $table = 'gelang_nfc';
    protected $primaryKey = 'id_gelang';

    protected $fillable = [
        'kode_gelang',
        'uid',
        'tipe',
        'status',
        'kondisi',
        'tanggal_aktivasi',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_aktivasi' => 'date:Y-m-d',
        ];
    }

    public function kunjungan(): HasOne
    {
        return $this->hasOne(Kunjungan::class, 'id_gelang', 'id_gelang');
    }
}
