# Panduan Developer

## 1. Teknologi
Laravel 13, PHP 8.3+, MySQL, Blade, Tailwind CSS (CDN).

## 2. Struktur Aplikasi
| Lokasi | Isi |
|---|---|
| `app/Http/Controllers/` | `RoomController`, `ReservationController`, `PaymentController`, `AuthController`, `AdminController` |
| `app/Services/` | `PriceCalculatorService`, `ReservationCodeService`, `AggregateReportService` |
| `app/Models/` | Model Eloquent per tabel (model auth: `Pengguna`) |
| `app/Http/Middleware/RoleMiddleware.php` | Pembatasan akses `user` dan `admin` |
| `app/Console/Commands/ExpireReservationsCommand.php` | Pembatalan otomatis reservasi kedaluwarsa |
| `resources/views/` | `user/`, `admin/`, `layouts/` |
| `routes/web.php` | Seluruh rute aplikasi |
| `database/migrations/` dan `database/seeders/` | Skema dan data demo |

## 3. Database
Ada 12 tabel:
`pengguna`, `tipe_kamar`, `fasilitas`, `tipe_kamar_fasilitas`, `foto_kamar`, `kamar`,
`layanan_tambahan`, `rekening_hotel`, `reservasi`, `detail_layanan_reservasi`,
`pembayaran`, `riwayat_verifikasi`.

Relasi utama:
- `tipe_kamar` 1..n `kamar`; `tipe_kamar` n..n `fasilitas`; `tipe_kamar` 1..n `foto_kamar`
- `pengguna` 1..n `reservasi`; `kamar` 1..n `reservasi`
- `reservasi` 1..n `pembayaran`; `pembayaran` 1..n `riwayat_verifikasi`
- `reservasi` n..n `layanan_tambahan` lewat `detail_layanan_reservasi`

## 4. Alur Status Reservasi
```
menunggu_pembayaran -> (unggah bukti) -> menunggu_verifikasi (status pembayaran)
        -> terkonfirmasi -> check_in -> check_out
        \-> batal (oleh tamu, admin, atau sistem)
```
- Pembuatan reservasi memakai transaksi database dan `lockForUpdate()` agar kamar tidak terpesan ganda.
- Batas pembayaran 24 jam. Command `php artisan reservasi:expire` membatalkan reservasi yang lewat batas.
- Saat check-in kamar menjadi `terisi`, saat check-out kembali `tersedia`.

## 5. Daftar Route
**Publik:** `GET /`, `GET /kamar/cari`, `GET /kamar/{id}`, `GET|POST /daftar`, `GET|POST /masuk`

**Tamu (login):** `GET /reservasi/buat/{id_kamar}`, `POST /reservasi/simpan`,
`GET /riwayat-reservasi`, `GET /reservasi/{kode}`, `POST /reservasi/{kode}/batal`,
`GET|POST /pembayaran/{kode}`, `GET|POST /profil`, `POST /profil/sandi`, `POST /keluar`

**Admin (prefix `/admin`, middleware `role:admin`):** `/dashboard`, `/verifikasi-pembayaran`,
`/reservasi`, `/checkin-checkout`, `/kamar`, `/layanan`, `/rekening`, `/pengguna`,
`/laporan`, `/laporan/export-csv`

## 6. Menjalankan untuk Pengembangan
1. Ikuti langkah instalasi di README.
2. Jalankan `php artisan serve`.
3. Setelah mengubah view, bersihkan cache dengan `php artisan view:clear`.
4. Foto kamar disimpan di `public/images/kamar/` dan dicatat di tabel `foto_kamar`.

## 7. Alur Kerja Git
- Branch utama: `main`. Fitur baru dikerjakan di branch `fitur/nama-fitur`.
- Commit dengan pesan jelas, lalu gabungkan lewat Pull Request.
- Jalankan `git pull` sebelum `git push`.

## 8. Catatan dan Keterbatasan Saat Ini
- Mengelola foto kamar masih lewat database, belum ada fitur upload di halaman admin.
- Pembatalan otomatis memerlukan command `reservasi:expire` dijadwalkan (scheduler atau cron).
- Pengujian otomatis baru berisi test bawaan Laravel.