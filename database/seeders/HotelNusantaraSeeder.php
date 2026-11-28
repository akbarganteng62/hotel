<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class HotelNusantaraSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Pengguna (Admin & User)
        DB::table('pengguna')->insert([
            [
                'id_pengguna' => 1,
                'nama' => 'Admin Hotel',
                'email' => 'admin@hotelnusantara.id',
                'no_telepon' => '0811-9876-0001',
                'password_hash' => Hash::make('AdminNusantara2026'),
                'role' => 'admin',
                'status' => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_pengguna' => 2,
                'nama' => 'Budi Santoso',
                'email' => 'budi.santoso@email.com',
                'no_telepon' => '0812-3456-7890',
                'password_hash' => Hash::make('RahasiaSantoso2025'),
                'role' => 'user',
                'status' => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_pengguna' => 3,
                'nama' => 'Siti Aminah',
                'email' => 'siti.aminah@email.com',
                'no_telepon' => '0819-7654-3210',
                'password_hash' => Hash::make('SitiAminah2026'),
                'role' => 'user',
                'status' => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 2. Tipe Kamar
        DB::table('tipe_kamar')->insert([
            [
                'id_tipe' => 1,
                'nama_tipe' => 'Standard Room',
                'deskripsi' => 'Kenyamanan esensial dengan sentuhan kerajinan lokal, ideal untuk pelancong solo atau pasangan yang mengutamakan relaksasi tenang.',
                'kapasitas' => 2,
                'harga_per_malam' => 350000.00,
            ],
            [
                'id_tipe' => 2,
                'nama_tipe' => 'Deluxe Room',
                'deskripsi' => 'Ruang lapang yang memadukan kenyamanan modern dengan pemandangan asri dari teras atau balkon pribadi. Dilengkapi kasur king-size berkualitas tinggi serta sentuhan ornamen kayu jati Nusantara.',
                'kapasitas' => 3,
                'harga_per_malam' => 550000.00,
            ],
            [
                'id_tipe' => 3,
                'nama_tipe' => 'Executive Suite',
                'deskripsi' => 'Pilihan utama keluarga dan eksekutif. Menampilkan ruang tamu terpisah, bathtub marmer mewah, dan balkon pemandangan kota.',
                'kapasitas' => 4,
                'harga_per_malam' => 900000.00,
            ],
        ]);

        // 3. Fasilitas
        DB::table('fasilitas')->insert([
            ['id_fasilitas' => 1, 'nama_fasilitas' => 'AC'],
            ['id_fasilitas' => 2, 'nama_fasilitas' => 'Wi-Fi Cepat'],
            ['id_fasilitas' => 3, 'nama_fasilitas' => 'Smart TV'],
            ['id_fasilitas' => 4, 'nama_fasilitas' => 'Kamar Mandi Dalam'],
            ['id_fasilitas' => 5, 'nama_fasilitas' => 'Balkon Pribadi'],
            ['id_fasilitas' => 6, 'nama_fasilitas' => 'Bathtub Marmer'],
            ['id_fasilitas' => 7, 'nama_fasilitas' => 'Kopi & Teh Pribadi'],
            ['id_fasilitas' => 8, 'nama_fasilitas' => 'Brankas Pribadi'],
        ]);

        // 4. Relasi Tipe Kamar - Fasilitas
        DB::table('tipe_kamar_fasilitas')->insert([
            ['id_tipe' => 1, 'id_fasilitas' => 1],
            ['id_tipe' => 1, 'id_fasilitas' => 2],
            ['id_tipe' => 1, 'id_fasilitas' => 3],
            ['id_tipe' => 1, 'id_fasilitas' => 4],

            ['id_tipe' => 2, 'id_fasilitas' => 1],
            ['id_tipe' => 2, 'id_fasilitas' => 2],
            ['id_tipe' => 2, 'id_fasilitas' => 3],
            ['id_tipe' => 2, 'id_fasilitas' => 4],
            ['id_tipe' => 2, 'id_fasilitas' => 5],
            ['id_tipe' => 2, 'id_fasilitas' => 7],
            ['id_tipe' => 2, 'id_fasilitas' => 8],

            ['id_tipe' => 3, 'id_fasilitas' => 1],
            ['id_tipe' => 3, 'id_fasilitas' => 2],
            ['id_tipe' => 3, 'id_fasilitas' => 3],
            ['id_tipe' => 3, 'id_fasilitas' => 4],
            ['id_tipe' => 3, 'id_fasilitas' => 5],
            ['id_tipe' => 3, 'id_fasilitas' => 6],
            ['id_tipe' => 3, 'id_fasilitas' => 7],
            ['id_tipe' => 3, 'id_fasilitas' => 8],
        ]);

        // 5. Unit Kamar Fisik
        DB::table('kamar')->insert([
            ['id_kamar' => 1, 'id_tipe' => 1, 'nomor_kamar' => '101', 'lantai' => 1, 'status' => 'tersedia'],
            ['id_kamar' => 2, 'id_tipe' => 1, 'nomor_kamar' => '102', 'lantai' => 1, 'status' => 'tersedia'],
            ['id_kamar' => 3, 'id_tipe' => 2, 'nomor_kamar' => '201', 'lantai' => 2, 'status' => 'tersedia'],
            ['id_kamar' => 4, 'id_tipe' => 2, 'nomor_kamar' => '202', 'lantai' => 2, 'status' => 'tersedia'],
            ['id_kamar' => 5, 'id_tipe' => 3, 'nomor_kamar' => '301', 'lantai' => 3, 'status' => 'tersedia'],
            ['id_kamar' => 6, 'id_tipe' => 3, 'nomor_kamar' => '302', 'lantai' => 3, 'status' => 'nonaktif'],
        ]);

        // 6. Layanan Tambahan
        DB::table('layanan_tambahan')->insert([
            [
                'id_layanan' => 1,
                'nama_layanan' => 'Paket Sarapan Nasi Goreng Nusantara',
                'jenis' => 'sarapan',
                'satuan' => 'porsi',
                'harga' => 35000.00,
                'aktif' => 1,
            ],
            [
                'id_layanan' => 2,
                'nama_layanan' => 'Paket Sarapan Continental',
                'jenis' => 'sarapan',
                'satuan' => 'porsi',
                'harga' => 45000.00,
                'aktif' => 1,
            ],
            [
                'id_layanan' => 3,
                'nama_layanan' => 'Laundry Reguler (Cuci, Kering & Setrika Rapih)',
                'jenis' => 'laundry',
                'satuan' => 'kg',
                'harga' => 15000.00,
                'aktif' => 1,
            ],
            [
                'id_layanan' => 4,
                'nama_layanan' => 'Antar-Jemput Stasiun (Gambir / Senen)',
                'jenis' => 'antar_jemput',
                'satuan' => 'trip',
                'harga' => 75000.00,
                'aktif' => 1,
            ],
            [
                'id_layanan' => 5,
                'nama_layanan' => 'Antar-Jemput Bandara (Soekarno-Hatta)',
                'jenis' => 'antar_jemput',
                'satuan' => 'trip',
                'harga' => 150000.00,
                'aktif' => 1,
            ],
        ]);

        // 7. Rekening Hotel
        DB::table('rekening_hotel')->insert([
            [
                'id_rekening' => 1,
                'nama_bank' => 'Bank Central Asia (BCA)',
                'nomor_rekening' => '1234567890',
                'atas_nama' => 'PT Hotel Nusantara Hospitality',
                'aktif' => 1,
            ],
            [
                'id_rekening' => 2,
                'nama_bank' => 'Bank Mandiri',
                'nomor_rekening' => '1370098765432',
                'atas_nama' => 'PT Hotel Nusantara Hospitality',
                'aktif' => 0,
            ],
        ]);
    }
}
