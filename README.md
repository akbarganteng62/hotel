# Sistem Reservasi Hotel Nusantara

Aplikasi web reservasi kamar hotel berbasis Laravel. Tamu dapat mencari kamar,
memesan, mengunggah bukti transfer, dan memantau reservasi. Admin memverifikasi
pembayaran, mengelola kamar, check-in/out, dan melihat laporan.

## Fitur Utama
**Tamu:** pencarian kamar berdasarkan tanggal dan kapasitas, detail kamar dengan
galeri foto, pemesanan dengan layanan tambahan, unggah bukti pembayaran, riwayat
dan pembatalan reservasi.
**Admin:** dashboard, verifikasi pembayaran, kelola reservasi, kamar, layanan,
rekening, dan pengguna, check-in/check-out, laporan dan ekspor CSV.

## Teknologi
Laravel 13, PHP 8.3+, MySQL, Blade, Tailwind CSS (CDN)

## Prasyarat
PHP 8.3+, Composer, MySQL (misalnya lewat Laragon), Git

## Instalasi
1. `git clone https://github.com/USERNAME/reservasi-hotel.git`
2. `cd reservasi-hotel`
3. `composer install`
4. `copy .env.example .env` lalu `php artisan key:generate`
5. Buat database MySQL, lalu isi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`
6. `php artisan migrate`
7. `php artisan db:seed --class=HotelNusantaraSeeder`
8. `php artisan serve` lalu buka http://127.0.0.1:8000

## Akun Uji (data demo)
| Peran | Email | Password |
|---|---|---|
| Admin | admin@hotelnusantara.id | AdminNusantara2026 |
| Tamu | budi.santoso@email.com | RahasiaSantoso2025 |

## Cara Penggunaan
Tamu: daftar/masuk → cari kamar → pesan → unggah bukti transfer (maks 24 jam).
Admin: masuk → Verifikasi Pembayaran → terima/tolak → check-in dan check-out.

## Screenshot
![Login](docs/screenshots/login.jpg)
![Beranda](docs/screenshots/beranda.jpg)
![Detail kamar](docs/screenshots/detailkmr.jpg)
![Dashboard admin](docs/screenshots/dasboardadmin.jpg)

## Dokumentasi
- [Panduan Pengguna](docs/user-guide.md)
- [Panduan Developer](docs/developer-guide.md)

## Kontributor
Proyek ini dikembangkan dalam rangka tugas *Capstone Project* Pengembangan Sistem Informasi.

| NIM | Nama |
|---|---|
| 245610046 | Artika Dhea Maharani |
| 245610039 | Filla Akbar Fadlilah |
| 245610022 | Siti Zulaika Akbar |
| 245610023 | Rendi Febrianto |
| 245610020 | Riski Setiawan |

## Lisensi
MIT, lihat berkas LICENSE.