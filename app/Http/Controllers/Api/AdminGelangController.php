<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GelangNfc;
use App\Services\KunjunganService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminGelangController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $status = $request->query('status');
        $search = $request->query('q');

        $query = GelangNfc::with(['kunjungan.pengunjung'])->orderByDesc('id_gelang');

        if ($status && in_array($status, ['siap_pakai', 'digunakan', 'nonaktif'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('uid', 'like', "%{$search}%")
                    ->orWhere('kode_gelang', 'like', "%{$search}%")
                    ->orWhere('tipe', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'success' => true,
            'message' => 'Inventaris gelang NFC berhasil diambil.',
            'data' => [
                'ringkasan' => [
                    'total' => GelangNfc::count(),
                    'digunakan' => GelangNfc::where('status', 'digunakan')->count(),
                    'siap_pakai' => GelangNfc::where('status', 'siap_pakai')->where('kondisi', 'baik')->count(),
                    'rusak_nonaktif' => GelangNfc::where(function ($q) {
                        $q->where('kondisi', 'rusak')->orWhere('status', 'nonaktif');
                    })->count(),
                ],
                'items' => $query->get(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        if ($request->has('uid') && is_string($request->input('uid'))) {
            $request->merge(['uid' => KunjunganService::normalizeUid($request->input('uid'))]);
        }

        $validated = $request->validate([
            'kode_gelang' => ['nullable', 'string', 'max:20', 'unique:gelang_nfc,kode_gelang'],
            'uid' => ['required', 'string', 'max:32', 'unique:gelang_nfc,uid'],
            'tipe' => ['required', 'string', 'max:30'],
            'kondisi' => ['nullable', 'in:baik,rusak'],
            'tanggal_aktivasi' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kondisi = $validated['kondisi'] ?? 'baik';
        $status = $kondisi === 'rusak' ? 'nonaktif' : 'siap_pakai';

        $gelang = GelangNfc::create([
            'kode_gelang' => $validated['kode_gelang'] ?? null,
            'uid' => $validated['uid'],
            'tipe' => $validated['tipe'],
            'status' => $status,
            'kondisi' => $kondisi,
            'tanggal_aktivasi' => $validated['tanggal_aktivasi'] ?? Carbon::today()->toDateString(),
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Gelang NFC baru berhasil didaftarkan.',
            'data' => $gelang,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $gelang = GelangNfc::findOrFail($id);

        if ($request->has('uid') && is_string($request->input('uid'))) {
            $request->merge(['uid' => KunjunganService::normalizeUid($request->input('uid'))]);
        }

        $validated = $request->validate([
            'kode_gelang' => ['nullable', 'string', 'max:20', 'unique:gelang_nfc,kode_gelang,'.$id.',id_gelang'],
            'uid' => ['sometimes', 'required', 'string', 'max:32', 'unique:gelang_nfc,uid,'.$id.',id_gelang'],
            'tipe' => ['sometimes', 'required', 'string', 'max:30'],
            'status' => ['sometimes', 'in:siap_pakai,digunakan,nonaktif'],
            'kondisi' => ['sometimes', 'in:baik,rusak'],
            'keterangan' => ['nullable', 'string'],
        ]);

        // Lindungi kebijakan sekali pakai: gelang yang sudah punya kunjungan tidak boleh dikembalikan ke siap_pakai
        if (($validated['status'] ?? null) === 'siap_pakai' && $gelang->kunjungan()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Gelang yang sudah pernah digunakan pada kunjungan tidak dapat dikembalikan ke status siap pakai.',
                'data' => null,
            ], 422);
        }

        if (($validated['kondisi'] ?? null) === 'rusak' && $gelang->status === 'siap_pakai') {
            $validated['status'] = 'nonaktif';
        }

        $gelang->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data gelang NFC berhasil diperbarui.',
            'data' => $gelang,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $gelang = GelangNfc::findOrFail($id);

        if ($gelang->kunjungan()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Gelang yang sudah memiliki riwayat kunjungan tidak dapat dihapus.',
                'data' => null,
            ], 422);
        }

        $gelang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Gelang NFC berhasil dihapus.',
            'data' => null,
        ]);
    }
}
