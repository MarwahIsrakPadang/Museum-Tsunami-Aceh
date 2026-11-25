<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Pengunjung;
use App\Services\KunjunganService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPengunjungController extends Controller
{
    public function __construct(private readonly KunjunganService $kunjunganService) {}

    public function index(Request $request): JsonResponse
    {
        $search = $request->query('q');
        $kategori = $request->query('kategori');
        $status = $request->query('status');
        $tanggal = $request->query('tanggal');

        $query = Pengunjung::with(['kunjunganTerbaru.gelangNfc'])
            ->orderByDesc('id_pengunjung');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('asal_daerah', 'like', "%{$search}%")
                    ->orWhere('instansi', 'like', "%{$search}%")
                    ->orWhere('nomor_identitas', 'like', "%{$search}%");
            });
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        if ($tanggal) {
            $query->whereDate('created_at', $tanggal);
        }

        if ($status === 'menunggu_gelang') {
            $query->whereDoesntHave('kunjungan');
        } elseif (in_array($status, ['terdaftar', 'sedang_berkunjung', 'selesai'], true)) {
            $query->whereHas('kunjunganTerbaru', fn ($q) => $q->where('status', $status));
        }

        $totalPengunjung = Pengunjung::count();
        $sedangBerkunjung = Kunjungan::where('status', 'sedang_berkunjung')->count();
        $selesaiKunjungan = Kunjungan::where('status', 'selesai')->count();
        $menungguGelang = Pengunjung::whereDoesntHave('kunjungan')->count();

        return response()->json([
            'success' => true,
            'message' => 'Data pengunjung berhasil diambil.',
            'data' => [
                'ringkasan' => [
                    'total_pengunjung' => $totalPengunjung,
                    'sedang_berkunjung' => $sedangBerkunjung,
                    'selesai_kunjungan' => $selesaiKunjungan,
                    'menunggu_gelang' => $menungguGelang,
                ],
                'items' => $query->get(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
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
            'id_gelang' => ['nullable', 'integer', 'exists:gelang_nfc,id_gelang'],
        ]);

        $idGelang = $validated['id_gelang'] ?? null;
        unset($validated['id_gelang']);

        $result = DB::transaction(function () use ($validated, $idGelang) {
            $pengunjung = Pengunjung::create($validated);
            $kunjungan = null;

            if ($idGelang) {
                $kunjungan = $this->kunjunganService->tautkanGelang($pengunjung->id_pengunjung, (int) $idGelang);
            }

            return [
                'pengunjung' => $pengunjung->load('kunjunganTerbaru.gelangNfc'),
                'kunjungan' => $kunjungan,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => $idGelang
                ? 'Pengunjung berhasil didaftarkan dan ditautkan dengan gelang NFC.'
                : 'Pengunjung berhasil didaftarkan.',
            'data' => $result,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $pengunjung = Pengunjung::with(['kunjungan.gelangNfc'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail pengunjung berhasil diambil.',
            'data' => $pengunjung,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $pengunjung = Pengunjung::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['sometimes', 'required', 'string', 'max:100'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_identitas' => ['nullable', 'string', 'max:30'],
            'nomor_identitas' => ['nullable', 'string', 'max:50'],
            'asal_daerah' => ['sometimes', 'required', 'string', 'max:100'],
            'instansi' => ['nullable', 'string', 'max:100'],
            'kategori' => ['sometimes', 'required', 'in:Domestik,Mancanegara,Pelajar/Mahasiswa,Rombongan'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['nullable', 'string'],
        ]);

        $pengunjung->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data pengunjung berhasil diperbarui.',
            'data' => $pengunjung->load('kunjunganTerbaru.gelangNfc'),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $pengunjung = Pengunjung::findOrFail($id);
        $pengunjung->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pengunjung berhasil dihapus.',
            'data' => null,
        ]);
    }
}
