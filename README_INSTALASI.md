# Panduan Instalasi Sistem Informasi Reservasi Hotel Nusantara (Laravel 11)

Paket kode ini dibangun sesuai dengan **DFD Level 0–3**, **ERD & Skema Tabel SQL (12 Tabel)**, **Wireframe/Mockup UI/UX (`U1`–`U10` & `A1`–`A9`)**, serta **SKPL & DPPL**.

## Langkah Pemasangan

1. **Buat proyek Laravel baru** (di Laragon / terminal):
   ```bash
   composer create-project laravel/laravel hotel-nusantara
   cd hotel-nusantara
   ```

2. **Salin seluruh folder** (`app`, `database`, `resources`, `routes`, `public`) dari arsip ZIP ini ke dalam direktori proyek Laravel Anda (timpa file yang sama).

3. **Konfigurasi `.env`**:
   ```env
   APP_NAME="Hotel Nusantara"
   APP_TIMEZONE=Asia/Jakarta

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hotel_reservasi
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Daftarkan Alias Middleware `role` & Model Auth**:
   - Di `config/auth.php`, ubah model `users` menjadi `App\Models\Pengguna::class`.
   - Di `bootstrap/app.php` (Laravel 11), tambahkan alias middleware:
     ```php
     ->withMiddleware(function (Middleware $middleware) {
         $middleware->alias([
             'role' => \App\Http\Middleware\RoleMiddleware::class,
         ]);
     })
     ```
   - Di `database/seeders/DatabaseSeeder.php`, panggil `$this->call(HotelNusantaraSeeder::class);`.

5. **Jalankan Migrasi & Seeder**:
   ```bash
   php artisan migrate --seed
   php artisan serve
   ```

## Akun Uji Coba (Seeder)
- **Admin Hotel:** `admin@hotelnusantara.id` | Password: `AdminNusantara2026`
- **Tamu (User):** `budi.santoso@email.com` | Password: `RahasiaSantoso2025`
