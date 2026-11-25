<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\KunjunganService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminKunjunganController extends Controller
{
    public function __construct(private readonly KunjunganService $kunjunganService) {}

    public function tautkan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_pengunjung' => ['required', 'integer', 'exists:pengunjung,id_pengunjung'],
            'id_gelang' => ['nullable', 'integer', 'exists:gelang_nfc,id_gelang'],
            'uid' => ['nullable', 'string', 'max:32'],
            'tanggal_operasional' => ['nullable', 'date'],
        ]);

        $kunjungan = $this->kunjunganService->tautkanGelang(
            (int) $validated['id_pengunjung'],
            isset($validated['id_gelang']) ? (int) $validated['id_gelang'] : null,
            $validated['uid'] ?? null,
            $validated['tanggal_operasional'] ?? null,
        );

        return response()->json([
            'success' => true,
            'message' => 'Gelang NFC berhasil ditautkan. Nomor ID harian: '.$kunjungan->nomor_id,
            'data' => $kunjungan,
        ], 201);
    }
}
