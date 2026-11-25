<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Pengunjung;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function stats(): JsonResponse
    {
        $today = Carbon::today()->toDateString();

        $totalPengunjung = Kunjungan::whereDate('tanggal_operasional', $today)->count();
        $pengunjungAktif = Kunjungan::whereDate('tanggal_operasional', $today)
            ->where('status', 'sedang_berkunjung')
            ->count();
        $kunjunganSelesai = Kunjungan::whereDate('tanggal_operasional', $today)
            ->where('status', 'selesai')
            ->count();
        $rataRataDurasi = Kunjungan::whereDate('tanggal_operasional', $today)
            ->where('status', 'selesai')
            ->whereNotNull('durasi')
            ->avg('durasi');

        return response()->json([
            'success' => true,
            'message' => 'Statistik publik berhasil diambil.',
            'data' => [
                'tanggal' => $today,
                'total_pengunjung' => $totalPengunjung,
                'pengunjung_aktif' => $pengunjungAktif,
                'kunjungan_selesai' => $kunjunganSelesai,
                'rata_rata_durasi' => $rataRataDurasi !== null ? (int) round($rataRataDurasi) : 0,
            ],
        ]);
    }

    public function pendaftaran(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_identitas' => ['nullable', 'string', 'max:30'],
            'nomor_identitas' => ['nullable', 'string', 'max:50'],
            'asal_daerah' => ['required', 'string', 'max:100'],
            'instansi' => ['nullable', 'string', 'max:100'],
            'kategori' => ['required', 'in:Domestik,Mancanegara,Pelajar/Mahasiswa,Rombongan'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['nullable', 'string'],
        ]);

        $pengunjung = Pengunjung::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil! Silakan menuju loket administrasi untuk pengambilan gelang NFC.',
            'data' => [
                'id_pengunjung' => $pengunjung->id_pengunjung,
                'nama' => $pengunjung->nama,
                'kategori' => $pengunjung->kategori,
                'asal_daerah' => $pengunjung->asal_daerah,
            ],
        ], 201);
    }
}
