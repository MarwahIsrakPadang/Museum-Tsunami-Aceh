# Sistem Manajemen Pengunjung Museum Tsunami Aceh

Aplikasi berbasis web untuk digitalisasi pencatatan kunjungan dan pemantauan durasi berkunjung di **Museum Tsunami Aceh**, Banda Aceh, dengan integrasi gelang/tag **NFC pasif (NTAG)** menggunakan **Web NFC API**.

## Ringkasan Proyek

Sistem ini dirancang untuk membantu pengelola museum dalam:

- Mengelola pendaftaran pengunjung secara mandiri maupun melalui loket administrasi.
- Menautkan identitas pengunjung dengan gelang NFC unik sekali pakai (_one-time use wristband_) serta penerbitan nomor urut kunjungan harian.
- Mencatat waktu masuk (_check-in_) dan waktu keluar (_check-out_) secara cepat melalui pemindaian NFC pada perangkat seluler tanpa instalasi aplikasi tambahan.
- Menghitung durasi kunjungan secara otomatis dan menyajikan statistik kunjungan harian secara _real-time_.

## Fitur Utama

- **Portal Publik:** Informasi edukasi museum, ringkasan statistik kunjungan agregat harian (tanpa menampilkan data pribadi), serta formulir pendaftaran pengunjung mandiri.
- **Dashboard Administrasi:** Pemantauan arus kunjungan harian, pengelolaan data pengunjung, penautan gelang NFC, riwayat kunjungan berdasarkan tanggal, serta manajemen inventaris gelang NFC.
- **Layanan Gerbang Masuk & Keluar:** Antarmuka responsif (_mobile-first_) untuk pemindaian gelang NFC saat _check-in_ dan _check-out_, dilengkapi fitur pencarian manual sebagai cadangan (_fallback_) serta kalkulasi durasi berkunjung otomatis.
- **Pemisahan Hak Akses:** Kontrol akses berbasis peran (_Role-Based Access Control_) untuk menjaga keamanan data operasional antar petugas.

## Teknologi yang Digunakan

| Komponen                | Teknologi                                         |
| :---------------------- | :------------------------------------------------ |
| **Backend**             | Laravel, PHP, RESTful API, Token Authentication   |
| **Frontend**            | Vue.js 3, Vite, Pinia, Vue Router, Tailwind CSS   |
| **Basis Data**          | MySQL                                             |
| **Integrasi Perangkat** | Web NFC API (`NDEFReader`) & Tag NFC Pasif (NTAG) |

## Persyaratan Lingkungan

- **Server:** PHP 8.2+, Composer, Node.js, dan MySQL.
- **Pemindaian NFC Fisik:** Smartphone Android dengan fitur NFC aktif, peramban **Google Chrome for Android**, serta koneksi **HTTPS**.
