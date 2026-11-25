<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GelangNfc;
use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function dashboard(Request $request): JsonResponse
    {
        $tanggal = $request->query('tanggal', Carbon::today()->toDateString());
        $status = $request->query('status');
        $kategori = $request->query('kategori');

        $baseQuery = Kunjungan::whereDate('tanggal_operasional', $tanggal);

        $totalKunjungan = (clone $baseQuery)->count();
        $pengunjungAktif = (clone $baseQuery)->where('status', 'sedang_berkunjung')->count();
        $kunjunganSelesai = (clone $baseQuery)->where('status', 'selesai')->count();
        $menungguCheckin = (clone $baseQuery)->where('status', 'terdaftar')->count();
        $rataRataDurasi = (clone $baseQuery)
            ->where('status', 'selesai')
            ->whereNotNull('durasi')
            ->avg('durasi');

        $gelangAktif = GelangNfc::where('status', 'digunakan')->count();
        $gelangSiapPakai = GelangNfc::where('status', 'siap_pakai')->where('kondisi', 'baik')->count();
        $gelangRusak = GelangNfc::where(function ($q) {
            $q->where('kondisi', 'rusak')->orWhere('status', 'nonaktif');
        })->count();

        $listQuery = Kunjungan::with(['pengunjung', 'gelangNfc'])
            ->whereDate('tanggal_operasional', $tanggal)
            ->orderByDesc('id_kunjungan');

        if ($status && in_array($status, ['terdaftar', 'sedang_berkunjung', 'selesai'], true)) {
            $listQuery->where('status', $status);
        }

        if ($kategori) {
            $listQuery->whereHas('pengunjung', function ($q) use ($kategori) {
                $q->where('kategori', $kategori);
            });
        }

        return response()->json([
            'success' => true,
            'message' => 'Data dashboard berhasil diambil.',
            'data' => [
                'tanggal' => $tanggal,
                'kpi' => [
                    'total_pengunjung' => $totalKunjungan,
                    'pengunjung_aktif' => $pengunjungAktif,
                    'kunjungan_selesai' => $kunjunganSelesai,
                    'menunggu_checkin' => $menungguCheckin,
                    'rata_rata_durasi' => $rataRataDurasi !== null ? (int) round($rataRataDurasi) : 0,
                ],
                'inventaris_gelang' => [
                    'aktif' => $gelangAktif,
                    'siap_pakai' => $gelangSiapPakai,
                    'rusak' => $gelangRusak,
                ],
                'kunjungan' => $listQuery->get(),
            ],
        ]);
    }

    public function riwayat(Request $request): JsonResponse
    {
        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');
        $status = $request->query('status');
        $kategori = $request->query('kategori');
        $search = $request->query('q');

        $query = Kunjungan::with(['pengunjung', 'gelangNfc'])
            ->orderByDesc('tanggal_operasional')
            ->orderByDesc('id_kunjungan');

        if ($tanggalMulai) {
            $query->whereDate('tanggal_operasional', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $query->whereDate('tanggal_operasional', '<=', $tanggalSelesai);
        }
        if ($status && in_array($status, ['terdaftar', 'sedang_berkunjung', 'selesai'], true)) {
            $query->where('status', $status);
        }
        if ($kategori) {
            $query->whereHas('pengunjung', fn ($q) => $q->where('kategori', $kategori));
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_id', 'like', "%{$search}%")
                    ->orWhereHas('pengunjung', fn ($pq) => $pq->where('nama', 'like', "%{$search}%")->orWhere('asal_daerah', 'like', "%{$search}%"))
                    ->orWhereHas('gelangNfc', fn ($gq) => $gq->where('uid', 'like', "%{$search}%")->orWhere('kode_gelang', 'like', "%{$search}%"));
            });
        }

        return response()->json([
            'success' => true,
            'message' => 'Riwayat kunjungan berhasil diambil.',
            'data' => $query->get(),
        ]);
    }
}
