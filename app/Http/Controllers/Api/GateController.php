<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Services\KunjunganService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GateController extends Controller
{
    public function __construct(private readonly KunjunganService $kunjunganService) {}

    public function checkin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'uid' => ['nullable', 'string', 'max:32'],
            'id_kunjungan' => ['nullable', 'integer'],
        ]);

        $result = $this->kunjunganService->prosesCheckin(
            $validated['uid'] ?? null,
            isset($validated['id_kunjungan']) ? (int) $validated['id_kunjungan'] : null,
        );

        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'],
        ], $result['status_code']);
    }

    public function checkinSearch(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $today = Carbon::today()->toDateString();

        $query = Kunjungan::with(['pengunjung', 'gelangNfc'])
            ->whereDate('tanggal_operasional', $today)
            ->where('status', 'terdaftar')
            ->orderBy('nomor_id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nomor_id', 'like', "%{$q}%")
                    ->orWhereHas('pengunjung', fn ($pq) => $pq->where('nama', 'like', "%{$q}%"))
                    ->orWhereHas('gelangNfc', fn ($gq) => $gq->where('uid', 'like', "%{$q}%")->orWhere('kode_gelang', 'like', "%{$q}%"));
            });
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar pengunjung siap check-in berhasil diambil.',
            'data' => $query->limit(20)->get(),
        ]);
    }

    public function checkinRecent(): JsonResponse
    {
        $today = Carbon::today()->toDateString();

        $totalCheckin = Kunjungan::whereDate('tanggal_operasional', $today)
            ->whereNotNull('waktu_masuk')
            ->count();
        $pengunjungAktif = Kunjungan::whereDate('tanggal_operasional', $today)
            ->where('status', 'sedang_berkunjung')
            ->count();
        $menungguCheckin = Kunjungan::whereDate('tanggal_operasional', $today)
            ->where('status', 'terdaftar')
            ->count();

        $recent = Kunjungan::with(['pengunjung', 'gelangNfc'])
            ->whereDate('tanggal_operasional', $today)
            ->whereNotNull('waktu_masuk')
            ->orderByDesc('waktu_masuk')
            ->limit(15)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat check-in terbaru berhasil diambil.',
            'data' => [
                'stats' => [
                    'total_checkin' => $totalCheckin,
                    'pengunjung_aktif' => $pengunjungAktif,
                    'menunggu_checkin' => $menungguCheckin,
                ],
                'recent' => $recent,
            ],
        ]);
    }

    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'uid' => ['nullable', 'string', 'max:32'],
            'id_kunjungan' => ['nullable', 'integer'],
        ]);

        $result = $this->kunjunganService->prosesCheckout(
            $validated['uid'] ?? null,
            isset($validated['id_kunjungan']) ? (int) $validated['id_kunjungan'] : null,
        );

        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'],
        ], $result['status_code']);
    }

    public function checkoutSearch(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        $query = Kunjungan::with(['pengunjung', 'gelangNfc'])
            ->where('status', 'sedang_berkunjung')
            ->orderBy('nomor_id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nomor_id', 'like', "%{$q}%")
                    ->orWhereHas('pengunjung', fn ($pq) => $pq->where('nama', 'like', "%{$q}%"))
                    ->orWhereHas('gelangNfc', fn ($gq) => $gq->where('uid', 'like', "%{$q}%")->orWhere('kode_gelang', 'like', "%{$q}%"));
            });
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar pengunjung aktif berhasil diambil.',
            'data' => $query->limit(20)->get(),
        ]);
    }

    public function checkoutRecent(): JsonResponse
    {
        $today = Carbon::today()->toDateString();

        $totalCheckout = Kunjungan::whereDate('tanggal_operasional', $today)
            ->where('status', 'selesai')
            ->count();
        $pengunjungDiDalam = Kunjungan::whereDate('tanggal_operasional', $today)
            ->where('status', 'sedang_berkunjung')
            ->count();
        $rataRataDurasi = Kunjungan::whereDate('tanggal_operasional', $today)
            ->where('status', 'selesai')
            ->whereNotNull('durasi')
            ->avg('durasi');

        $recent = Kunjungan::with(['pengunjung', 'gelangNfc'])
            ->whereDate('tanggal_operasional', $today)
            ->where('status', 'selesai')
            ->orderByDesc('waktu_keluar')
            ->limit(15)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat check-out terbaru berhasil diambil.',
            'data' => [
                'stats' => [
                    'total_checkout' => $totalCheckout,
                    'pengunjung_di_dalam' => $pengunjungDiDalam,
                    'rata_rata_durasi' => $rataRataDurasi !== null ? (int) round($rataRataDurasi) : 0,
                ],
                'recent' => $recent,
            ],
        ]);
    }
}
