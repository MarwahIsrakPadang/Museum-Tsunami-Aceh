<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan';
    protected $primaryKey = 'id_kunjungan';

    protected $fillable = [
        'id_pengunjung',
        'id_gelang',
        'nomor_id',
        'tanggal_operasional',
        'waktu_masuk',
        'waktu_keluar',
        'durasi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_operasional' => 'date:Y-m-d',
            'waktu_masuk' => 'datetime',
            'waktu_keluar' => 'datetime',
            'durasi' => 'integer',
        ];
    }

    public function pengunjung(): BelongsTo
    {
        return $this->belongsTo(Pengunjung::class, 'id_pengunjung', 'id_pengunjung');
    }

    public function gelangNfc(): BelongsTo
    {
        return $this->belongsTo(GelangNfc::class, 'id_gelang', 'id_gelang');
    }
}
