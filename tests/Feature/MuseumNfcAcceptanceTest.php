<?php

namespace Tests\Feature;

use App\Models\GelangNfc;
use App\Models\Kunjungan;
use App\Models\Pengunjung;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MuseumNfcAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $checkinUser;
    private User $checkoutUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Admin Test',
            'username' => 'admin',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->checkinUser = User::create([
            'nama' => 'Gate In Test',
            'username' => 'checkin',
            'password' => Hash::make('password123'),
            'role' => 'checkin',
        ]);

        $this->checkoutUser = User::create([
            'nama' => 'Gate Out Test',
            'username' => 'checkout',
            'password' => Hash::make('password123'),
            'role' => 'checkout',
        ]);
    }

    public function test_01_dan_02_pendaftaran_valid_dan_validasi_input(): void
    {
        // 1. Pendaftaran Valid
        $res = $this->postJson('/api/public/pendaftaran', [
            'nama' => 'Teuku Umar',
            'asal_daerah' => 'Banda Aceh',
            'kategori' => 'Domestik',
        ]);
        $res->assertCreated()->assertJsonPath('success', true);
        $this->assertDatabaseHas('pengunjung', ['nama' => 'Teuku Umar']);

        // 2. Validasi Input Pendaftaran (tidak lengkap)
        $resInvalid = $this->postJson('/api/public/pendaftaran', [
            'nama' => '',
        ]);
        $resInvalid->assertStatus(422)->assertJsonValidationErrors(['nama', 'asal_daerah', 'kategori']);
    }

    public function test_03_sampai_08_dan_15_sampai_18_siklus_gelang_penautan_dan_checkin(): void
    {
        $p1 = Pengunjung::create(['nama' => 'Pengunjung 1', 'asal_daerah' => 'Aceh', 'kategori' => 'Domestik']);
        $p2 = Pengunjung::create(['nama' => 'Pengunjung 2', 'asal_daerah' => 'Medan', 'kategori' => 'Domestik']);
        $p3 = Pengunjung::create(['nama' => 'Pengunjung 3', 'asal_daerah' => 'Jakarta', 'kategori' => 'Domestik']);

        $g1 = GelangNfc::create(['kode_gelang' => 'GLG-01', 'uid' => '04:AA:BB:CC:DD:EE:01', 'tipe' => 'NTAG215', 'tanggal_aktivasi' => today()]);
        $g2 = GelangNfc::create(['kode_gelang' => 'GLG-02', 'uid' => '04:AA:BB:CC:DD:EE:02', 'tipe' => 'NTAG215', 'tanggal_aktivasi' => today()]);
        $g3 = GelangNfc::create(['kode_gelang' => 'GLG-03', 'uid' => '04:AA:BB:CC:DD:EE:03', 'tipe' => 'NTAG215', 'tanggal_aktivasi' => today()]);
        $gBelumTaut = GelangNfc::create(['kode_gelang' => 'GLG-04', 'uid' => '04:AA:BB:CC:DD:EE:04', 'tipe' => 'NTAG215', 'tanggal_aktivasi' => today()]);

        // 4. Tolak UID Tidak Terdaftar
        $this->actingAs($this->checkinUser, 'sanctum')
            ->postJson('/api/gate/checkin', ['uid' => 'FF:FF:FF:FF:FF:FF'])
            ->assertStatus(404)
            ->assertJsonPath('message', 'Gelang Tidak Terdaftar');

        // 15. Tolak Gelang Belum Ditautkan
        $this->actingAs($this->checkinUser, 'sanctum')
            ->postJson('/api/gate/checkin', ['uid' => $gBelumTaut->uid])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Gelang Belum Ditautkan');

        // 18 & 7. Penautan Gelang & Nomor ID Harian Unik (001, 002)
        $taut1 = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/admin/kunjungan/tautkan', [
                'id_pengunjung' => $p1->id_pengunjung,
                'id_gelang' => $g1->id_gelang,
            ]);
        $taut1->assertCreated()->assertJsonPath('data.nomor_id', '001');

        $taut2 = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/admin/kunjungan/tautkan', [
                'id_pengunjung' => $p2->id_pengunjung,
                'id_gelang' => $g2->id_gelang,
            ]);
        $taut2->assertCreated()->assertJsonPath('data.nomor_id', '002');

        // 8. Reset Nomor ID Harian pada hari berikutnya (mulai dari 001 tanpa hapus riwayat lama)
        $tomorrow = Carbon::tomorrow()->toDateString();
        $tautBesok = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/admin/kunjungan/tautkan', [
                'id_pengunjung' => $p3->id_pengunjung,
                'id_gelang' => $g3->id_gelang,
                'tanggal_operasional' => $tomorrow,
            ]);
        $tautBesok->assertCreated()->assertJsonPath('data.nomor_id', '001');
        $this->assertEquals(3, Kunjungan::count());

        // 3, 5, 6. Identifikasi UID NFC, Pencocokan Identitas, dan Check-in Valid
        $checkin = $this->actingAs($this->checkinUser, 'sanctum')
            ->postJson('/api/gate/checkin', ['uid' => strtolower($g1->uid)]);
        $checkin->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nomor_id', '001')
            ->assertJsonPath('data.nama', 'Pengunjung 1')
            ->assertJsonPath('data.status', 'sedang_berkunjung');

        // 17. Tolak Gelang Lama (Hari Sebelumnya)
        $gLama = GelangNfc::create(['kode_gelang' => 'GLG-OLD', 'uid' => '04:AA:BB:CC:DD:EE:99', 'tipe' => 'NTAG215', 'status' => 'digunakan', 'tanggal_aktivasi' => Carbon::yesterday()]);
        Kunjungan::create([
            'id_pengunjung' => $p1->id_pengunjung,
            'id_gelang' => $gLama->id_gelang,
            'nomor_id' => '001',
            'tanggal_operasional' => Carbon::yesterday()->toDateString(),
            'status' => 'terdaftar',
        ]);
        $this->actingAs($this->checkinUser, 'sanctum')
            ->postJson('/api/gate/checkin', ['uid' => $gLama->uid])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Gelang Tidak Berlaku');
    }

    public function test_09_10_11_16_checkout_durasi_dan_tolak_checkin_ulang(): void
    {
        $p = Pengunjung::create(['nama' => 'Cut Nyak', 'asal_daerah' => 'Aceh Besar', 'kategori' => 'Domestik']);
        $g = GelangNfc::create(['kode_gelang' => 'GLG-CO', 'uid' => '04:11:22:33:44:55:66', 'tipe' => 'NTAG215', 'status' => 'digunakan', 'tanggal_aktivasi' => today()]);

        $k = Kunjungan::create([
            'id_pengunjung' => $p->id_pengunjung,
            'id_gelang' => $g->id_gelang,
            'nomor_id' => '001',
            'tanggal_operasional' => today()->toDateString(),
            'waktu_masuk' => Carbon::now()->subMinutes(45),
            'status' => 'sedang_berkunjung',
        ]);

        // 9 & 11. Check-out Valid & Perhitungan Durasi Akurat
        $co = $this->actingAs($this->checkoutUser, 'sanctum')
            ->postJson('/api/gate/checkout', ['uid' => $g->uid]);
        $co->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'selesai')
            ->assertJsonPath('data.durasi', 45);

        // 10. Tolak Check-out Tidak Aktif (sudah selesai)
        $this->actingAs($this->checkoutUser, 'sanctum')
            ->postJson('/api/gate/checkout', ['uid' => $g->uid])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Kunjungan Tidak Ditemukan atau Sudah Selesai');

        // 16. Tolak Check-in Ulang (Hari Sama)
        $this->actingAs($this->checkinUser, 'sanctum')
            ->postJson('/api/gate/checkin', ['uid' => $g->uid])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Gelang Tidak Berlaku');
    }

    public function test_12_13_14_dashboard_publik_dan_filter_riwayat(): void
    {
        $p = Pengunjung::create(['nama' => 'Rahasia PII', 'asal_daerah' => 'Sabang', 'kategori' => 'Domestik']);
        $g = GelangNfc::create(['kode_gelang' => 'GLG-M', 'uid' => '04:99:88:77:66:55:44', 'tipe' => 'NTAG215', 'status' => 'digunakan', 'tanggal_aktivasi' => today()]);
        Kunjungan::create([
            'id_pengunjung' => $p->id_pengunjung,
            'id_gelang' => $g->id_gelang,
            'nomor_id' => '001',
            'tanggal_operasional' => today()->toDateString(),
            'waktu_masuk' => now()->subMinutes(10),
            'status' => 'sedang_berkunjung',
        ]);

        // 13. Informasi Publik tanpa PII
        $pub = $this->getJson('/api/public/stats');
        $pub->assertOk()->assertJsonPath('data.pengunjung_aktif', 1);
        $this->assertStringNotContainsString('Rahasia PII', $pub->getContent());

        // 12. Dashboard Monitoring
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/admin/dashboard?tanggal='.today()->toDateString())
            ->assertOk()
            ->assertJsonPath('data.kpi.pengunjung_aktif', 1);

        // 14. Filter Riwayat Kunjungan
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/admin/riwayat?tanggal_mulai='.today()->toDateString().'&tanggal_selesai='.today()->toDateString())
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_19_20_21_login_rbac_dan_fallback_manual(): void
    {
        // 19. Validasi Login (kredensial salah ditolak)
        $this->postJson('/api/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertStatus(401);

        // 20. Proteksi Hak Akses (RBAC)
        $this->actingAs($this->checkinUser, 'sanctum')
            ->getJson('/api/admin/dashboard')
            ->assertStatus(403);
        $this->actingAs($this->checkoutUser, 'sanctum')
            ->getJson('/api/admin/gelang')
            ->assertStatus(403);

        // 21. Pencarian Manual Fallback (Check-in & Check-out)
        $p = Pengunjung::create(['nama' => 'Fallback Visitor', 'asal_daerah' => 'Pidie', 'kategori' => 'Domestik']);
        $g = GelangNfc::create(['kode_gelang' => 'GLG-FB', 'uid' => '04:77:66:55:44:33:22', 'tipe' => 'NTAG215', 'status' => 'digunakan', 'tanggal_aktivasi' => today()]);
        $k = Kunjungan::create([
            'id_pengunjung' => $p->id_pengunjung,
            'id_gelang' => $g->id_gelang,
            'nomor_id' => '010',
            'tanggal_operasional' => today()->toDateString(),
            'status' => 'terdaftar',
        ]);

        $this->actingAs($this->checkinUser, 'sanctum')
            ->getJson('/api/gate/checkin/search?q=010')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->actingAs($this->checkinUser, 'sanctum')
            ->postJson('/api/gate/checkin', ['id_kunjungan' => $k->id_kunjungan])
            ->assertOk()
            ->assertJsonPath('data.status', 'sedang_berkunjung');

        $this->actingAs($this->checkoutUser, 'sanctum')
            ->getJson('/api/gate/checkout/search?q=Fallback')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->actingAs($this->checkoutUser, 'sanctum')
            ->postJson('/api/gate/checkout', ['id_kunjungan' => $k->id_kunjungan])
            ->assertOk()
            ->assertJsonPath('data.status', 'selesai');
    }
}
