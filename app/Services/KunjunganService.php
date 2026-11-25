<?php

namespace App\Services;

use App\Models\GelangNfc;
use App\Models\Kunjungan;
use App\Models\Pengunjung;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganService
{
    public static function normalizeUid(string $uid): string
    {
        return strtoupper(trim($uid));
    }

    /**
     * Menautkan pengunjung dengan gelang NFC siap_pakai dalam satu transaksi DB.
     */
    public function tautkanGelang(int $idPengunjung, ?int $idGelang = null, ?string $uid = null, ?string $tanggalOperasional = null): Kunjungan
    {
        return DB::transaction(function () use ($idPengunjung, $idGelang, $uid, $tanggalOperasional) {
            $pengunjung = Pengunjung::findOrFail($idPengunjung);

            $gelangQuery = GelangNfc::lockForUpdate();
            if ($idGelang !== null) {
                $gelang = $gelangQuery->where('id_gelang', $idGelang)->first();
            } elseif ($uid !== null) {
                $gelang = $gelangQuery->where('uid', self::normalizeUid($uid))->first();
            } else {
                throw ValidationException::withMessages([
                    'id_gelang' => ['Gelang NFC wajib dipilih atau dipindai.'],
                ]);
            }

            if (! $gelang) {
                throw ValidationException::withMessages([
                    'id_gelang' => ['Gelang NFC tidak ditemukan.'],
                ]);
            }

            if ($gelang->status !== 'siap_pakai' || $gelang->kondisi !== 'baik') {
                throw ValidationException::withMessages([
                    'id_gelang' => ['Gelang NFC tidak dalam status siap pakai atau kondisinya rusak.'],
                ]);
            }

            if (Kunjungan::where('id_gelang', $gelang->id_gelang)->exists()) {
                throw ValidationException::withMessages([
                    'id_gelang' => ['Gelang NFC ini sudah pernah ditautkan ke kunjungan lain (kebijakan sekali pakai).'],
                ]);
            }

            $tanggal = $tanggalOperasional ?? Carbon::today()->toDateString();

            $maxNomor = Kunjungan::whereDate('tanggal_operasional', $tanggal)
                ->lockForUpdate()
                ->selectRaw('MAX(CAST(nomor_id AS UNSIGNED)) as max_nomor')
                ->value('max_nomor');

            $nextNomor = str_pad((string) (((int) $maxNomor) + 1), 3, '0', STR_PAD_LEFT);

            $kunjungan = Kunjungan::create([
                'id_pengunjung' => $pengunjung->id_pengunjung,
                'id_gelang' => $gelang->id_gelang,
                'nomor_id' => $nextNomor,
                'tanggal_operasional' => $tanggal,
                'waktu_masuk' => null,
                'waktu_keluar' => null,
                'durasi' => null,
                'status' => 'terdaftar',
            ]);

            $gelang->update(['status' => 'digunakan']);

            return $kunjungan->load(['pengunjung', 'gelangNfc']);
        });
    }

    /**
     * Proses Check-in (Gate In) via UID NFC atau id_kunjungan (fallback manual).
     *
     * @return array{status_code: int, success: bool, message: string, data: mixed}
     */
    public function prosesCheckin(?string $uid = null, ?int $idKunjungan = null): array
    {
        return DB::transaction(function () use ($uid, $idKunjungan) {
            if ($uid !== null && trim($uid) !== '') {
                $normalizedUid = self::normalizeUid($uid);
                $gelang = GelangNfc::where('uid', $normalizedUid)->first();

                if (! $gelang) {
                    return [
                        'status_code' => 404,
                        'success' => false,
                        'message' => 'Gelang Tidak Terdaftar',
                        'data' => ['uid' => $normalizedUid],
                    ];
                }

                $kunjungan = Kunjungan::with(['pengunjung', 'gelangNfc'])
                    ->where('id_gelang', $gelang->id_gelang)
                    ->lockForUpdate()
                    ->first();

                if (! $kunjungan) {
                    return [
                        'status_code' => 422,
                        'success' => false,
                        'message' => 'Gelang Belum Ditautkan',
                        'data' => [
                            'kode_gelang' => $gelang->kode_gelang,
                            'uid' => $gelang->uid,
                        ],
                    ];
                }
            } elseif ($idKunjungan !== null) {
                $kunjungan = Kunjungan::with(['pengunjung', 'gelangNfc'])
                    ->where('id_kunjungan', $idKunjungan)
                    ->lockForUpdate()
                    ->first();

                if (! $kunjungan) {
                    return [
                        'status_code' => 404,
                        'success' => false,
                        'message' => 'Data Kunjungan Tidak Ditemukan',
                        'data' => null,
                    ];
                }
            } else {
                return [
                    'status_code' => 422,
                    'success' => false,
                    'message' => 'UID gelang atau ID kunjungan wajib diisi.',
                    'data' => null,
                ];
            }

            $today = Carbon::today()->toDateString();
            $tanggalKunjungan = Carbon::parse($kunjungan->tanggal_operasional)->toDateString();

            if ($kunjungan->status !== 'terdaftar' || $tanggalKunjungan !== $today) {
                return [
                    'status_code' => 422,
                    'success' => false,
                    'message' => 'Gelang Tidak Berlaku',
                    'data' => [
                        'id_kunjungan' => $kunjungan->id_kunjungan,
                        'nomor_id' => $kunjungan->nomor_id,
                        'status' => $kunjungan->status,
                        'tanggal_operasional' => $tanggalKunjungan,
                        'nama' => $kunjungan->pengunjung?->nama,
                        'kode_gelang' => $kunjungan->gelangNfc?->kode_gelang,
                        'uid' => $kunjungan->gelangNfc?->uid,
                    ],
                ];
            }

            $now = Carbon::now();
            $kunjungan->update([
                'waktu_masuk' => $now,
                'status' => 'sedang_berkunjung',
            ]);

            $kunjungan->refresh()->load(['pengunjung', 'gelangNfc']);

            return [
                'status_code' => 200,
                'success' => true,
                'message' => 'Check-in Berhasil',
                'data' => [
                    'id_kunjungan' => $kunjungan->id_kunjungan,
                    'nomor_id' => $kunjungan->nomor_id,
                    'tanggal_operasional' => $tanggalKunjungan,
                    'kode_gelang' => $kunjungan->gelangNfc?->kode_gelang,
                    'uid' => $kunjungan->gelangNfc?->uid,
                    'nama' => $kunjungan->pengunjung?->nama,
                    'asal_daerah' => $kunjungan->pengunjung?->asal_daerah,
                    'kategori' => $kunjungan->pengunjung?->kategori,
                    'waktu_masuk' => $kunjungan->waktu_masuk?->toIso8601String(),
                    'status' => $kunjungan->status,
                ],
            ];
        });
    }

    /**
     * Proses Check-out (Gate Out) via UID NFC atau id_kunjungan (fallback manual).
     *
     * @return array{status_code: int, success: bool, message: string, data: mixed}
     */
    public function prosesCheckout(?string $uid = null, ?int $idKunjungan = null): array
    {
        return DB::transaction(function () use ($uid, $idKunjungan) {
            if ($uid !== null && trim($uid) !== '') {
                $normalizedUid = self::normalizeUid($uid);
                $gelang = GelangNfc::where('uid', $normalizedUid)->first();

                if (! $gelang) {
                    return [
                        'status_code' => 404,
                        'success' => false,
                        'message' => 'Gelang Tidak Terdaftar',
                        'data' => ['uid' => $normalizedUid],
                    ];
                }

                $kunjungan = Kunjungan::with(['pengunjung', 'gelangNfc'])
                    ->where('id_gelang', $gelang->id_gelang)
                    ->where('status', 'sedang_berkunjung')
                    ->lockForUpdate()
                    ->first();
            } elseif ($idKunjungan !== null) {
                $kunjungan = Kunjungan::with(['pengunjung', 'gelangNfc'])
                    ->where('id_kunjungan', $idKunjungan)
                    ->where('status', 'sedang_berkunjung')
                    ->lockForUpdate()
                    ->first();
            } else {
                return [
                    'status_code' => 422,
                    'success' => false,
                    'message' => 'UID gelang atau ID kunjungan wajib diisi.',
                    'data' => null,
                ];
            }

            if (! $kunjungan) {
                return [
                    'status_code' => 422,
                    'success' => false,
                    'message' => 'Kunjungan Tidak Ditemukan atau Sudah Selesai',
                    'data' => null,
                ];
            }

            $waktuKeluar = Carbon::now();
            $waktuMasuk = Carbon::parse($kunjungan->waktu_masuk);
            $durasi = (int) $waktuMasuk->diffInMinutes($waktuKeluar);

            $kunjungan->update([
                'waktu_keluar' => $waktuKeluar,
                'durasi' => $durasi,
                'status' => 'selesai',
            ]);

            $kunjungan->refresh()->load(['pengunjung', 'gelangNfc']);

            return [
                'status_code' => 200,
                'success' => true,
                'message' => 'Check-out Berhasil',
                'data' => [
                    'id_kunjungan' => $kunjungan->id_kunjungan,
                    'nomor_id' => $kunjungan->nomor_id,
                    'nama' => $kunjungan->pengunjung?->nama,
                    'asal_daerah' => $kunjungan->pengunjung?->asal_daerah,
                    'kategori' => $kunjungan->pengunjung?->kategori,
                    'kode_gelang' => $kunjungan->gelangNfc?->kode_gelang,
                    'uid' => $kunjungan->gelangNfc?->uid,
                    'waktu_masuk' => $kunjungan->waktu_masuk?->toIso8601String(),
                    'waktu_keluar' => $kunjungan->waktu_keluar?->toIso8601String(),
                    'durasi' => $kunjungan->durasi,
                    'status' => $kunjungan->status,
                ],
            ];
        });
    }
}
