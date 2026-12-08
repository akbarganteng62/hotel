# Panduan Pengguna

Panduan ini menjelaskan cara memakai Sistem Reservasi Hotel Nusantara.

## A. Panduan untuk Tamu

### 1. Mendaftar dan masuk
1. Buka halaman **Daftar** (`/daftar`), isi nama, email, nomor telepon, dan kata sandi.
2. Setelah terdaftar, masuk lewat halaman **Masuk** (`/masuk`).

### 2. Mencari kamar
1. Di Beranda, isi tanggal check-in, check-out, dan jumlah tamu, lalu klik **Cari Kamar**.
2. Sistem hanya menampilkan kamar yang masih kosong pada tanggal tersebut.
3. Klik sebuah kamar untuk melihat galeri foto, fasilitas, dan harga per malam.

### 3. Membuat reservasi
1. Pada halaman detail kamar, klik tombol pesan.
2. Pilih layanan tambahan (misalnya sarapan atau laundry) bila diperlukan.
3. Periksa ringkasan biaya (jumlah malam x harga kamar + layanan), lalu simpan.
4. Reservasi mendapat kode `RSV-TTTTBBHH-NNN` dan berstatus **Menunggu Pembayaran**.

### 4. Membayar
1. Buka **Riwayat Reservasi**, pilih reservasi, lalu halaman **Pembayaran**.
2. Transfer sesuai nominal ke rekening hotel yang tertera.
3. Unggah bukti transfer (format JPG/PNG, maksimal 2 MB).
4. Pembayaran harus dilakukan **dalam 24 jam**. Jika lewat, reservasi dibatalkan otomatis.

### 5. Setelah membayar
- Status menjadi **Menunggu Verifikasi**, lalu **Terkonfirmasi** setelah admin menerima.
- Jika ditolak, alasannya ditampilkan dan Anda dapat mengunggah bukti baru.
- Reservasi dapat dibatalkan dari Riwayat Reservasi selama belum check-in.

### 6. Profil
Menu **Profil** dipakai untuk mengubah data diri dan kata sandi.

## B. Panduan untuk Admin

Masuk dengan akun admin, lalu menu admin ada di `/admin/dashboard`.

| Menu | Fungsi |
|---|---|
| Dashboard | Ringkasan reservasi dan pembayaran |
| Verifikasi Pembayaran | Lihat bukti transfer, lalu terima atau tolak (penolakan wajib beralasan) |
| Reservasi | Daftar semua reservasi dan pembatalan oleh admin |
| Check-in / Check-out | Proses tamu datang dan pergi |
| Kamar | Tambah kamar, ubah status, ubah data tipe kamar |
| Layanan | Kelola layanan tambahan dan harganya |
| Rekening | Kelola rekening hotel untuk transfer |
| Pengguna | Aktifkan atau nonaktifkan akun pengguna |
| Laporan | Laporan reservasi dan pendapatan, dapat diekspor ke CSV |

## C. Status Reservasi
| Status | Arti |
|---|---|
| menunggu_pembayaran | Menunggu tamu membayar (batas 24 jam) |
| terkonfirmasi | Pembayaran sudah diterima admin |
| check_in | Tamu sedang menginap |
| check_out | Tamu sudah selesai menginap |
| batal | Dibatalkan oleh tamu, admin, atau sistem |

## D. Pertanyaan Umum
- **Lupa kata sandi?** Hubungi admin hotel.
- **Bukti transfer ditolak?** Unggah ulang bukti yang jelas dan nominalnya sesuai.