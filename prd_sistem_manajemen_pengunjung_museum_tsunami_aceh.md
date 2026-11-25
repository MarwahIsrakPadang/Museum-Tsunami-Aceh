# PRODUCT REQUIREMENTS DOCUMENT (PRD)
**Judul Proyek:** Pengembangan Sistem Manajemen Pengunjung Museum Tsunami Aceh Berbasis Web Menggunakan Gelang NFC untuk Monitoring Kunjungan dan Durasi Berkunjung  
**Objek Penelitian:** Museum Tsunami Aceh, Banda Aceh  
**Arsitektur Utama:** Laravel (Backend REST API) + Vue.js (Frontend SPA) + MySQL + Web NFC API  

---

## 1. Ringkasan Proyek & Konteks

Sistem ini adalah aplikasi berbasis web untuk mendigitalisasi dan memantau alur kunjungan di **Museum Tsunami Aceh**. Sistem mengintegrasikan identifikasi fisik berbasis **gelang NFC pasif (NTAG)** yang dibaca menggunakan peramban pada *smartphone* Android melalui **Web NFC API** tanpa memerlukan instalasi aplikasi Android khusus (APK).

### Tujuan Utama
1. Mengelola pendaftaran pengunjung (mandiri melalui web maupun oleh admin di loket).
2. Menautkan identitas pengunjung dengan gelang NFC unik dan menerbitkan Nomor ID harian.
3. Mencatat waktu masuk (*check-in*) dan waktu keluar (*check-out*) melalui pemindaian gelang NFC.
4. Menghitung durasi kunjungan secara otomatis berdasarkan selisih waktu masuk dan keluar.
5. Menyajikan informasi *monitoring* jumlah pengunjung aktif (secara *real-time* bagi publik & admin) serta riwayat kunjungan historis bagi pengelola museum.

### Batasan Ruang Lingkup (*Out of Scope*)
AI Agent **tidak boleh** menambahkan fitur di luar ruang lingkup berikut:
- Pembayaran tiket atau *payment gateway*.
- Pemesanan tiket daring (*online ticketing/booking* berbayar).
- Pengelolaan inventaris koleksi museum.
- Pelacakan posisi/lokasi pengunjung di dalam ruangan (*indoor tracking*).
- Pengembangan aplikasi *mobile native* (Android/iOS).

---

## 2. Tech Stack & Arsitektur Sistem

| Lapisan | Teknologi | Spesifikasi & Tanggung Jawab |
| :--- | :--- | :--- |
| **Frontend** | **Vue 3 (Composition API) + Vite** | Membangun *Single Page Application* (SPA) responsif untuk desktop (Admin) dan *mobile browser* (Petugas Gate). Menggunakan **Vue Router**, **Pinia** (state management & auth), **Axios** (HTTP client), dan **Tailwind CSS** (atau Bootstrap 5). |
| **Integrasi Hardware** | **Web NFC API (`NDEFReader`)** | Dijalankan langsung melalui Vue Composable (`useWebNfc.js`) pada browser **Chrome for Android** di atas protokol **HTTPS** untuk membaca `serialNumber` (UID) tag NFC. |
| **Backend** | **Laravel (PHP 8.2+)** | Menyediakan RESTful API JSON, autentikasi berbasis token (**Laravel Sanctum**), *Role-Based Access Control* (RBAC), validasi aturan bisnis gelang NFC, transaksi database, dan kalkulasi durasi. |
| **Database** | **MySQL** | Penyimpanan data relasional terstruktur untuk pengguna, pengunjung, inventaris gelang NFC, dan riwayat kunjungan. |
| **Media Fisik** | **Gelang NFC Pasif (NTAG215)** | Menyimpan UID unik permanen bawaan chip tanpa baterai. |

---

## 3. Peran Pengguna & Hak Akses (*Role-Based Access Control*)

Sistem memiliki **4 aktor** dengan pemisahan otorisasi yang ketat pada rute Vue Router maupun *middleware* Laravel API:

1. **Pengunjung (Publik / Tanpa Login):**
   - Mengakses halaman Beranda informasi edukasi Museum Tsunami Aceh.
   - Melihat statistik publik agregat (Total Pengunjung Hari Ini, Pengunjung Aktif, Kunjungan Selesai, Rata-rata Durasi) **tanpa** dapat melihat data pribadi pengunjung lain.
   - Melakukan **Pendaftaran Mandiri** melalui formulir online di beranda.
2. **Admin / Petugas Administrasi (`role: admin` — Wajib Login):**
   - Mendaftarkan pengunjung secara langsung di loket.
   - Mengelola data pengunjung (CRUD, pencarian, filter status/kategori/tanggal).
   - Mengelola inventaris gelang NFC (tambah gelang baru via input/tap NFC, ubah status/kondisi, hapus gelang nonaktif).
   - **Menautkan (*pairing*)** data pengunjung dengan gelang NFC berstatus `siap_pakai`.
   - Mengakses Dashboard Monitoring lengkap dan halaman Riwayat Kunjungan berdasarkan tanggal/periode.
   - Mengelola akun pengguna sistem (`users`).
3. **Petugas Check-in (`role: checkin` — Wajib Login):**
   - Mengakses halaman **Gate In (Check-in Masuk)**.
   - Memindai gelang NFC pengunjung saat memasuki gerbang utama menggunakan Web NFC pada smartphone Android.
   - Menggunakan fitur pencarian manual (Nama / Nomor ID harian) jika sensor NFC gagal membaca gelang.
4. **Petugas Check-out (`role: checkout` — Wajib Login):**
   - Mengakses halaman **Gate Out (Check-out Keluar)**.
   - Memindai gelang NFC pengunjung saat meninggalkan museum menggunakan Web NFC pada smartphone Android.
   - Menggunakan fitur pencarian manual pengunjung aktif jika gelang gagal dibaca.

> **Catatan Akses Admin:** Untuk kemudahan operasional dan pengujian lapangan, akun dengan `role: admin` juga diperbolehkan mengakses halaman Check-in dan Check-out jika diperlukan, namun akun `checkin` dan `checkout` **wajib ditolak (403 Forbidden)** jika mencoba mengakses rute/endpoint khusus `admin`.

---

## 4. Aturan Bisnis Utama (*Core Business Rules*)

AI Agent wajib menegakkan aturan domain berikut pada lapisan *Backend Service* dan *Database Constraint*:

### A. Kebijakan Gelang Sekali Pakai (*One-Time Use Wristband*)
- Setiap chip NTAG memiliki **UID unik dan permanen** (contoh format: `04:A1:B2:C3:D4:E5:80`).
- **Relasi 1 Gelang = Maksimal 1 Kunjungan:** Satu gelang NFC hanya dapat ditautkan ke satu transaksi kunjungan sepanjang masa pakainya.
- Setelah pengunjung melakukan **Check-out**, gelang fisik **dibawa pulang oleh pengunjung** dan tidak dapat digunakan kembali.
- Sistem **wajib menolak** pemindaian check-in apabila gelang tersebut sudah pernah dipakai, baik pada hari yang sama maupun pada hari-hari berikutnya.
- Pengunjung yang datang kembali pada hari lain menggunakan profil pengunjung (atau daftar baru), namun wajib diberikan **gelang baru** dengan UID berbeda.

### B. Pemisahan `UID` Fisik dan `Nomor ID` Harian
- **`uid`:** Identitas permanen bawaan chip NFC. Digunakan sistem untuk validasi pemindaian dan penelusuran riwayat jangka panjang.
- **`nomor_id`:** Nomor urut harian berbentuk string 3 digit (`001`, `002`, `003`, dst.) yang digenerate otomatis oleh sistem saat Admin menautkan gelang dengan pengunjung pada `tanggal_operasional` berjalan. Nomor ini tidak dicetak pada fisik gelang, melainkan berfungsi membantu petugas mengenali urutan pengunjung di lapangan.
- **Aturan Reset Harian:** `nomor_id` dimulai kembali dari `001` pada setiap pergantian `tanggal_operasional`. Kombinasi `(nomor_id, tanggal_operasional)` wajib unik. Riwayat kunjungan hari-hari sebelumnya tidak boleh terhapus atau tertimpa akibat reset ini.

### C. Siklus Status (*State Machine*)
- **Status Gelang (`gelang_nfc.status`):**
  - `siap_pakai`: Gelang baru terdaftar di inventaris, kondisi `baik`, dan belum pernah ditautkan ke kunjungan mana pun.
  - `digunakan`: Gelang telah ditautkan ke suatu kunjungan (terkunci permanen untuk kunjungan tersebut).
  - `nonaktif`: Gelang rusak atau tidak layak pakai.
- **Status Kunjungan (`kunjungan.status`):**
  - `terdaftar`: Data pengunjung telah ditautkan dengan gelang NFC oleh Admin, `nomor_id` telah diterbitkan, namun pengunjung belum melewati gerbang check-in (`waktu_masuk = NULL`).
  - `sedang_berkunjung`: Pengunjung telah melewati proses check-in yang valid (`waktu_masuk` terisi). Dihitung sebagai **Pengunjung Aktif**.
  - `selesai`: Pengunjung telah melewati proses check-out yang valid (`waktu_keluar` dan `durasi` terisi).

---

## 5. Perancangan Basis Data (*MySQL Schema*)

Buat 4 migrasi tabel utama berikut di Laravel:

### 1. Tabel `users`
| Kolom | Tipe Data | Constraint & Keterangan |
| :--- | :--- | :--- |
| `id_user` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `nama` | `VARCHAR(50)` | Not Null |
| `username` | `VARCHAR(30)` | Unique, Not Null |
| `password` | `VARCHAR(255)` | Not Null (Bcrypt Hash) |
| `role` | `ENUM('admin', 'checkin', 'checkout')` | Not Null |
| `created_at` | `TIMESTAMP` | Nullable |
| `updated_at` | `TIMESTAMP` | Nullable |

### 2. Tabel `pengunjung`
*(Menggabungkan atribut struktur tabel basis data & atribut demografis formulir antarmuka)*
| Kolom | Tipe Data | Constraint & Keterangan |
| :--- | :--- | :--- |
| `id_pengunjung` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `nama` | `VARCHAR(100)` | Not Null (Nama lengkap pengunjung) |
| `jenis_kelamin` | `ENUM('Laki-laki', 'Perempuan')` | Nullable |
| `tanggal_lahir` | `DATE` | Nullable |
| `jenis_identitas` | `VARCHAR(30)` | Nullable (`KTP`, `Paspor`, `Kartu Pelajar`, dll.) |
| `nomor_identitas` | `VARCHAR(50)` | Nullable |
| `asal_daerah` | `VARCHAR(100)` | Nullable (Kota / Negara asal) |
| `instansi` | `VARCHAR(100)` | Nullable (Asal sekolah/kampus/instansi) |
| `kategori` | `ENUM('Domestik', 'Mancanegara', 'Pelajar/Mahasiswa', 'Rombongan')` | Default `'Domestik'` |
| `no_telepon` | `VARCHAR(20)` | Nullable |
| `email` | `VARCHAR(100)` | Nullable |
| `alamat` | `TEXT` | Nullable |
| `created_at` | `TIMESTAMP` | Nullable |
| `updated_at` | `TIMESTAMP` | Nullable |

### 3. Tabel `gelang_nfc`
| Kolom | Tipe Data | Constraint & Keterangan |
| :--- | :--- | :--- |
| `id_gelang` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `kode_gelang` | `VARCHAR(20)` | Unique, Nullable (Kode inventaris internal, mis. `GLG-001`) |
| `uid` | `VARCHAR(32)` | Unique, Not Null (UID chip NFC terstandar uppercase, mis. `04:A1:B2:C3:D4:E5:80`) |
| `tipe` | `VARCHAR(30)` | Not Null (Misal: `NTAG215`) |
| `status` | `ENUM('siap_pakai', 'digunakan', 'nonaktif')` | Default `'siap_pakai'` |
| `kondisi` | `ENUM('baik', 'rusak')` | Default `'baik'` |
| `tanggal_aktivasi` | `DATE` | Not Null |
| `keterangan` | `TEXT` | Nullable |
| `created_at` | `TIMESTAMP` | Nullable |
| `updated_at` | `TIMESTAMP` | Nullable |

### 4. Tabel `kunjungan`
| Kolom | Tipe Data | Constraint & Keterangan |
| :--- | :--- | :--- |
| `id_kunjungan` | `BIGINT UNSIGNED` | Primary Key, Auto Increment |
| `id_pengunjung` | `BIGINT UNSIGNED` | Foreign Key -> `pengunjung.id_pengunjung` (`ON DELETE CASCADE`) |
| `id_gelang` | `BIGINT UNSIGNED` | Foreign Key -> `gelang_nfc.id_gelang`, **UNIQUE** (Menjamin 1 gelang = 1 kunjungan) |
| `nomor_id` | `VARCHAR(10)` | Not Null (Nomor urut harian: `001`, `002`, ...) |
| `tanggal_operasional` | `DATE` | Not Null |
| `waktu_masuk` | `DATETIME` | Nullable (Terisi saat Check-in) |
| `waktu_keluar` | `DATETIME` | Nullable (Terisi saat Check-out) |
| `durasi` | `INT` | Nullable (Lama kunjungan dalam satuan **menit**) |
| `status` | `ENUM('terdaftar', 'sedang_berkunjung', 'selesai')` | Default `'terdaftar'` |
| `created_at` | `TIMESTAMP` | Nullable |
| `updated_at` | `TIMESTAMP` | Nullable |
| **Composite Index** | `UNIQUE(nomor_id, tanggal_operasional)` | Mencegah duplikasi Nomor ID pada hari operasional yang sama |

---

## 6. Spesifikasi API Endpoints & Alur Logika Backend (Laravel)

Semua response API menggunakan format JSON terstandar (`{ success: boolean, message: string, data: object|array }`).

### A. Public Endpoints
- `GET /api/public/stats`
  - Mengembalikan metrik agregat hari ini: `total_pengunjung`, `pengunjung_aktif` (`status = 'sedang_berkunjung'`), `kunjungan_selesai` (`status = 'selesai'`), `rata_rata_durasi` (dalam menit). **Tidak mengembalikan PII (data pribadi)**.
- `POST /api/public/pendaftaran`
  - Validasi input form pendaftaran mandiri -> simpan ke tabel `pengunjung`.

### B. Auth Endpoints
- `POST /api/login` -> Autentikasi `username` & `password`, mengembalikan Sanctum token + objek user (`id_user`, `nama`, `username`, `role`).
- `POST /api/logout` -> Revoke token aktif.
- `GET /api/me` -> Mendapatkan profil user terautentikasi.

### C. Admin Endpoints (`middleware: auth:sanctum, role:admin`)
- `GET /api/admin/dashboard?tanggal=YYYY-MM-DD`
  - Mengembalikan ringkasan KPI kunjungan pada tanggal terpilih, ringkasan inventaris gelang (`aktif`, `siap_pakai`, `rusak`), serta daftar kunjungan terbaru (mendukung filter `status` dan `kategori`).
- `GET /api/admin/pengunjung` & `POST /api/admin/pengunjung` & `PUT /api/admin/pengunjung/{id}`
  - Mengelola data pengunjung. Pada `POST /api/admin/pengunjung`, jika disertakan `id_gelang` (pendaftaran loket langsung dengan gelang), jalankan penautan sekaligus dalam satu transaksi.
- `GET /api/admin/gelang` & `POST /api/admin/gelang` & `PUT /api/admin/gelang/{id}` & `DELETE /api/admin/gelang/{id}`
  - Mengelola master data gelang NFC. Normalisasi `uid` menjadi huruf kapital (`strtoupper(trim($uid))`).
- `POST /api/admin/kunjungan/tautkan`
  - **Input:** `id_pengunjung`, `id_gelang` (atau `uid`).
  - **Validasi:** Pastikan gelang berstatus `siap_pakai` dan kondisi `baik`.
  - **Proses (DB Transaction):**
    1. Tentukan `tanggal_operasional = now()->toDateString()`.
    2. Cari `MAX(CAST(nomor_id AS UNSIGNED))` pada `tanggal_operasional` tersebut. Jika belum ada, set `1`; jika ada, tambah `1`. Format menjadi 3 digit (`str_pad($next, 3, '0', STR_PAD_LEFT)`).
    3. Buat record di `kunjungan` dengan `status = 'terdaftar'`, `waktu_masuk = null`.
    4. Update `gelang_nfc.status = 'digunakan'`.
- `GET /api/admin/riwayat?tanggal_mulai=...&tanggal_selesai=...`
  - Mengambil riwayat kunjungan lengkap dengan relasi `pengunjung` dan `gelangNfc`.

### D. Gate Check-in Endpoints (`middleware: auth:sanctum, role:checkin,admin`)
- `POST /api/gate/checkin`
  - **Input:** `uid` (dari Web NFC) ATAU `id_kunjungan` (dari pencarian manual fallback).
  - **Urutan Validasi Wajib (Sesuai Sequence Diagram):**
    1. Cari gelang berdasarkan `uid`. Jika tidak ditemukan -> return HTTP 404 dengan pesan: **`"Gelang Tidak Terdaftar"`**.
    2. Cari record `kunjungan` yang tertaut dengan `id_gelang`. Jika tidak ditemukan -> return HTTP 422 dengan pesan: **`"Gelang Belum Ditautkan"`**.
    3. Periksa apakah `kunjungan.status === 'terdaftar'` **DAN** `kunjungan.tanggal_operasional === hari ini`. Jika salah satunya tidak terpenuhi (misal sudah `sedang_berkunjung`, `selesai`, atau tanggal kemarin) -> return HTTP 422 dengan pesan: **`"Gelang Tidak Berlaku"`**.
    4. Jika seluruh validasi lolos: update `waktu_masuk = now()`, `status = 'sedang_berkunjung'`. Return HTTP 200 beserta detail pengunjung, `nomor_id`, `kode_gelang`, `uid`, dan `waktu_masuk`.
- `GET /api/gate/checkin/search?q=...`
  - Mencari daftar kunjungan berstatus `terdaftar` pada hari ini berdasarkan `nama` pengunjung atau `nomor_id` (untuk mekanisme fallback manual).
- `GET /api/gate/checkin/recent`
  - Mengambil daftar kunjungan yang baru melakukan check-in hari ini beserta statistik ringkas Gate In.

### E. Gate Check-out Endpoints (`middleware: auth:sanctum, role:checkout,admin`)
- `POST /api/gate/checkout`
  - **Input:** `uid` (dari Web NFC) ATAU `id_kunjungan` (dari pencarian manual fallback).
  - **Urutan Validasi & Kalkulasi Wajib (Sesuai Sequence Diagram):**
    1. Cari gelang berdasarkan `uid`. Jika tidak ditemukan -> return HTTP 404 dengan pesan: **`"Gelang Tidak Terdaftar"`**.
    2. Cari record `kunjungan` milik `id_gelang` tersebut yang memiliki `status === 'sedang_berkunjung'`.
    3. Jika tidak ditemukan (belum check-in atau sudah selesai check-out) -> return HTTP 422 dengan pesan: **`"Kunjungan Tidak Ditemukan atau Sudah Selesai"`**.
    4. Jika ditemukan:
       - Set `waktu_keluar = now()`.
       - Hitung `durasi` dalam satuan menit: `(int) Carbon::parse($kunjungan->waktu_masuk)->diffInMinutes($waktu_keluar)`.
       - Update `status = 'selesai'`.
       - Return HTTP 200 beserta detail lengkap kunjungan (`nama`, `asal_daerah`, `kode_gelang`, `uid`, `waktu_masuk`, `waktu_keluar`, `durasi`).
- `GET /api/gate/checkout/search?q=...`
  - Mencari daftar kunjungan berstatus `sedang_berkunjung` berdasarkan `nama` pengunjung atau `nomor_id` (mekanisme fallback manual).
- `GET /api/gate/checkout/recent`
  - Mengambil daftar kunjungan berstatus `selesai` terbaru hari ini beserta metrik Gate Out.

---

## 7. Spesifikasi Frontend Vue.js (Views & Composables)

### A. Vue Composable: `src/composables/useWebNfc.js`
Buat composable khusus untuk menangani pembacaan NFC berbasis browser dengan aman:
- **Deteksi Dukungan:** Mengecek `'NDEFReader' in window` dan `window.isSecureContext` (HTTPS). Jika tidak didukung (misalnya dibuka dari browser desktop biasa), tampilkan status indikator `"Browser/Perangkat Tidak Mendukung Web NFC - Gunakan Pencarian Manual"` tanpa membuat aplikasi *crash*.
- **Fungsi `startScan(onTagRead)`:**
  - Menginisialisasi `const ndef = new NDEFReader()`, memanggil `await ndef.scan()`.
  - Mendengarkan event `reading` -> mengambil `event.serialNumber`.
  - Melakukan normalisasi string UID: `event.serialNumber.trim().toUpperCase()`.
  - Memanggil callback `onTagRead(normalizedUid)` yang langsung menembak API Laravel (`/api/gate/checkin`, `/api/gate/checkout`, atau mengisi form registrasi gelang).
  - Mengelola state `isScanning`, `sensorStatus` (`SIAP PINDAI`, `MEMINDAI...`, `TIDAK TERSEDIA`), dan `errorMessage`.

### B. Daftar Halaman Vue (`src/views/`)
1. **`HomeView.vue` (`/`) — Beranda Publik:**
   - Header navigasi (Beranda, Monitoring, Pendaftaran, tombol Login Petugas).
   - 4 Kartu Statistik Publik (`Total Pengunjung`, `Pengunjung Aktif`, `Kunjungan Selesai`, `Rata-rata Durasi`).
   - Kartu informasi Zona Edukasi Memorial (Lorong Tsunami & Sumur Doa, Ruang Audio Visual, Jembatan Harapan) & Badge Kategori Pengunjung.
   - **Formulir Pendaftaran Pengunjung Mandiri** lengkap dengan tombol Kirim & Reset serta notifikasi umpan balik.
2. **`LoginView.vue` (`/login`) — Autentikasi Petugas:**
   - Form login (`username`, `password`). Setelah sukses, arahkan otomatis berdasarkan `role`:
     - `admin` -> `/admin/dashboard`
     - `checkin` -> `/gate/checkin`
     - `checkout` -> `/gate/checkout`
3. **`AdminDashboardView.vue` (`/admin/dashboard`) — Dashboard Monitoring:**
   - Pemilih tanggal operasional, tombol pintas `+ Pengunjung Baru`.
   - 4 Kartu Statistik Kunjungan + 3 Kartu Status Stok Gelang NFC (`Gelang Aktif`, `Gelang Siap Pakai`, `Gelang Rusak`).
   - Filter tab cepat (`Semua`, `Aktif`, `Selesai`, `Domestik`, `Mancanegara`) & tabel monitoring kunjungan (dilengkapi fitur ekspor/filter riwayat per tanggal).
4. **`AdminPengunjungView.vue` (`/admin/pengunjung`) — Kelola Pengunjung & Penautan:**
   - 4 Kartu ringkasan (`Total Pengunjung`, `Sedang Berkunjung`, `Selesai Kunjungan`, `Menunggu Gelang`).
   - Kolom pencarian & filter status/kategori/tanggal.
   - Tabel pengunjung dengan tombol aksi kontekstual: tombol **`Tautkan`** (membuka modal pemilihan/scan gelang siap pakai) bagi pengunjung yang belum ditautkan, atau tombol **`Detail`** untuk melihat riwayatnya.
   - Form **Tambah Pengunjung Loket** di bagian bawah/modal dengan opsi langsung memilih dropdown `Gelang Diberikan` (`siap_pakai`).
5. **`AdminGelangView.vue` (`/admin/gelang`) — Inventaris Gelang NFC:**
   - 4 Kartu ringkasan stok (`Total Gelang`, `Terpakai (Aktif)`, `Siap di Loket`, `Rusak / Nonaktif`).
   - Banner informasi kebijakan gelang (1 Gelang 1 Kunjungan, Nomor ID Reset Harian, Gelang Sekali Pakai).
   - Tabel daftar gelang NFC & tombol aksi (Detail, Ubah Kondisi, Hapus).
   - Form **Daftarkan Gelang NFC Baru** yang dilengkapi tombol **`Tap NFC`** untuk mengisi field `UID Chip NFC` otomatis dari sensor smartphone Android.
6. **`GateCheckinView.vue` (`/gate/checkin`) — Gate In (Check-in Masuk):**
   - Tata letak *mobile-first* yang nyaman digunakan petugas di pintu masuk menggunakan smartphone Android.
   - 4 Kartu indikator (`Total Check-in`, `Pengunjung Aktif`, `Sensor NFC: SIAP PINDAI`).
   - Panel pemindaian dengan tombol utama **`Aktifkan Pembacaan Web NFC`** serta input fallback **`Cari Pengunjung Tertaut (Nama/Nomor ID)`**.
   - Panel hasil validasi (Kartu hijau besar `"Check-in Berhasil"` berisi ID Gelang, Nomor ID harian, UID, Nama, Asal, Waktu Masuk; atau kartu merah besar saat ditolak).
   - Tabel `Riwayat Masuk Terbaru`.
7. **`GateCheckoutView.vue` (`/gate/checkout`) — Gate Out (Check-out Keluar):**
   - Tata letak *mobile-first* untuk petugas di pintu keluar.
   - Kartu indikator (`Total Check-out`, `Pengunjung di Dalam`, `Rata-rata Durasi`, pengingat `Gelang Sekali Pakai: DIBAWA PULANG`).
   - Panel pemindaian Web NFC & input fallback **`Cari Pengunjung Aktif (Nama/Nomor ID)`**.
   - Panel hasil validasi yang menonjolkan **`TOTAL DURASI BERKUNJUNG: XX Menit`**, waktu masuk, waktu keluar, dan data pengunjung.
   - Tabel `Riwayat Selesai Terbaru`.

---

## 8. Kriteria Keberhasilan (*Black Box Acceptance Criteria*)

Sistem dinyatakan selesai dan siap diuji apabila memenuhi seluruh **21 skenario pengujian** berikut:

1. **Pendaftaran Valid:** Input data pengunjung valid tersimpan ke tabel `pengunjung`.
2. **Validasi Input Pendaftaran:** Input data tidak lengkap ditolak dengan pesan error validasi.
3. **Identifikasi UID NFC:** Pemindaian gelang terdaftar via Web NFC berhasil membaca UID dan mengenali data gelang.
4. **Tolak UID Tidak Terdaftar:** Pemindaian gelang yang belum terdaftar di inventaris ditolak dengan pesan `"Gelang Tidak Terdaftar"`.
5. **Pencocokan Identitas Gelang:** Pemindaian UID terdaftar & tertaut menampilkan data gelang dan kunjungan yang sesuai.
6. **Check-in Valid:** Pemindaian gelang berstatus `terdaftar` pada tanggal operasional berjalan mencatat `waktu_masuk` dan mengubah status menjadi `sedang_berkunjung`.
7. **Nomor ID Harian Unik:** Penautan dua gelang pada hari operasional yang sama menghasilkan `nomor_id` berbeda secara berurutan (`001`, `002`).
8. **Reset Nomor ID Harian:** Penautan pertama pada hari operasional berikutnya memulai `nomor_id` kembali dari `001` tanpa menghapus riwayat kunjungan sebelumnya.
9. **Check-out Valid:** Pemindaian gelang dengan status `sedang_berkunjung` mencatat `waktu_keluar` dan mengubah status menjadi `selesai`.
10. **Tolak Check-out Tidak Aktif:** Pemindaian gelang tanpa kunjungan aktif ditolak dengan pesan `"Kunjungan Tidak Ditemukan atau Sudah Selesai"`.
11. **Perhitungan Durasi Akurat:** Sistem menghitung selisih waktu masuk dan waktu keluar dalam satuan menit dengan akurat saat check-out.
12. **Dashboard Monitoring:** Halaman dashboard menampilkan jumlah pengunjung aktif dan kunjungan selesai secara akurat.
13. **Informasi Publik:** Halaman beranda publik menampilkan jumlah pengunjung aktif tanpa membocorkan data pribadi pengunjung.
14. **Filter Riwayat Kunjungan:** Admin dapat memilih tanggal tertentu dan melihat catatan kunjungan sesuai tanggal tersebut.
15. **Tolak Gelang Belum Ditautkan:** Pemindaian gelang terdaftar yang belum ditautkan saat check-in ditolak dengan pesan `"Gelang Belum Ditautkan"`.
16. **Tolak Check-in Ulang (Hari Sama):** Gelang yang sudah check-out ditolak saat dipindai kembali untuk check-in pada hari yang sama (`"Gelang Tidak Berlaku"`).
17. **Tolak Gelang Lama (Hari Berikutnya):** Gelang bekas kunjungan hari sebelumnya ditolak saat dipindai kembali pada hari berikutnya (`"Gelang Tidak Berlaku"`).
18. **Penautan Gelang:** Admin berhasil menautkan pengunjung dengan gelang berstatus `siap_pakai`.
19. **Validasi Login:** Login dengan kredensial salah ditolak oleh sistem.
20. **Proteksi Hak Akses (RBAC):** Petugas check-in/check-out ditolak saat mencoba mengakses halaman/endpoint khusus admin.
21. **Pencarian Manual Fallback:** Petugas dapat mencari pengunjung tertaut/aktif berdasarkan Nama atau Nomor ID dan melanjutkan proses check-in/check-out ketika NFC gagal terbaca.