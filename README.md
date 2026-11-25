# Sistem Manajemen Pengunjung Museum Tsunami Aceh (Web NFC)

Aplikasi berbasis web untuk mendigitalisasi dan memantau alur kunjungan di **Museum Tsunami Aceh** menggunakan gelang/stiker NFC pasif (**NTAG**) melalui **Web NFC API** pada browser Chrome for Android.

## Tech Stack
- **Backend:** Laravel 13 (PHP 8.4) + Laravel Sanctum + MySQL
- **Frontend:** Vue 3 (Composition API) + Vite + Pinia + Vue Router + Tailwind CSS
- **Hardware:** Web NFC API (`NDEFReader`) untuk membaca UID chip NFC (NTAG213/215/216)

## Fitur Utama
- **Publik (`/`):** Statistik kunjungan harian real-time tanpa PII, informasi zona edukasi memorial, dan formulir pendaftaran mandiri.
- **Admin (`/admin/dashboard`, `/admin/pengunjung`, `/admin/gelang`):** Monitoring KPI harian, ekspor CSV, manajemen pengunjung & penautan gelang NFC, serta inventaris gelang NFC dengan fitur *Tap NFC*.
- **Gate In (`/gate/checkin`):** Pemindaian Web NFC untuk check-in masuk + fallback pencarian manual (Nama/Nomor ID).
- **Gate Out (`/gate/checkout`):** Pemindaian Web NFC untuk check-out keluar, kalkulasi durasi berkunjung otomatis (menit), + fallback pencarian manual.

## Instalasi & Menjalankan
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
```

## Akun Default (Seeder)
| Role | Username | Password |
| :--- | :--- | :--- |
| Admin | `admin` | `password123` |
| Petugas Check-in | `checkin` | `password123` |
| Petugas Check-out | `checkout` | `password123` |

> **Catatan Web NFC:** Pemindaian NFC fisik memerlukan **Chrome for Android** di perangkat Android ber-NFC dan diakses melalui protokol **HTTPS**.
