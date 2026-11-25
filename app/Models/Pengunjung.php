<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengunjung extends Model
{
    use HasFactory;

    protected $table = 'pengunjung';
    protected $primaryKey = 'id_pengunjung';

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'jenis_identitas',
        'nomor_identitas',
        'asal_daerah',
        'instansi',
        'kategori',
        'no_telepon',
        'email',
        'alamat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date:Y-m-d',
        ];
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'id_pengunjung', 'id_pengunjung');
    }

    public function kunjunganTerbaru(): HasOne
    {
        return $this->hasOne(Kunjungan::class, 'id_pengunjung', 'id_pengunjung')->latestOfMany('id_kunjungan');
    }
}
