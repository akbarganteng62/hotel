<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // D1: pengguna
        Schema::create('pengguna', function (Blueprint $table) {
            $table->increments('id_pengguna');
            $table->string('nama', 100);
            $table->string('email', 100)->unique('uq_pengguna_email');
            $table->string('no_telepon', 20);
            $table->string('password_hash', 255);
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // D2: tipe_kamar
        Schema::create('tipe_kamar', function (Blueprint $table) {
            $table->increments('id_tipe');
            $table->string('nama_tipe', 50)->unique('uq_tipe_nama');
            $table->text('deskripsi')->nullable();
            $table->unsignedTinyInteger('kapasitas');
            $table->decimal('harga_per_malam', 12, 2);
        });

        // D2: fasilitas
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->increments('id_fasilitas');
            $table->string('nama_fasilitas', 50)->unique('uq_fasilitas_nama');
        });

        // D2: tipe_kamar_fasilitas (Asosiasi M:N)
        Schema::create('tipe_kamar_fasilitas', function (Blueprint $table) {
            $table->unsignedInteger('id_tipe');
            $table->unsignedInteger('id_fasilitas');
            $table->primary(['id_tipe', 'id_fasilitas']);

            $table->foreign('id_tipe', 'fk_tkf_tipe')
                ->references('id_tipe')->on('tipe_kamar')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_fasilitas', 'fk_tkf_fasilitas')
                ->references('id_fasilitas')->on('fasilitas')
                ->onDelete('cascade')->onUpdate('cascade');
        });

        // D2: foto_kamar
        Schema::create('foto_kamar', function (Blueprint $table) {
            $table->increments('id_foto');
            $table->unsignedInteger('id_tipe');
            $table->string('path_foto', 255);
            $table->unsignedTinyInteger('urutan')->default(1);

            $table->foreign('id_tipe', 'fk_foto_tipe')
                ->references('id_tipe')->on('tipe_kamar')
                ->onDelete('cascade')->onUpdate('cascade');
        });

        // D2: kamar
        Schema::create('kamar', function (Blueprint $table) {
            $table->increments('id_kamar');
            $table->unsignedInteger('id_tipe');
            $table->string('nomor_kamar', 10)->unique('uq_kamar_nomor');
            $table->unsignedTinyInteger('lantai');
            $table->enum('status', ['tersedia', 'terisi', 'nonaktif'])->default('tersedia');

            $table->foreign('id_tipe', 'fk_kamar_tipe')
                ->references('id_tipe')->on('tipe_kamar')
                ->onDelete('restrict')->onUpdate('cascade');
        });

        // D4: layanan_tambahan
        Schema::create('layanan_tambahan', function (Blueprint $table) {
            $table->increments('id_layanan');
            $table->string('nama_layanan', 100);
            $table->enum('jenis', ['sarapan', 'laundry', 'antar_jemput']);
            $table->string('satuan', 30);
            $table->decimal('harga', 12, 2);
            $table->boolean('aktif')->default(true);
        });

        // D6: rekening_hotel
        Schema::create('rekening_hotel', function (Blueprint $table) {
            $table->increments('id_rekening');
            $table->string('nama_bank', 50);
            $table->string('nomor_rekening', 30);
            $table->string('atas_nama', 100);
            $table->boolean('aktif')->default(true);
        });

        // D3: reservasi
        Schema::create('reservasi', function (Blueprint $table) {
            $table->increments('id_reservasi');
            $table->string('kode_reservasi', 20)->unique('uq_reservasi_kode');
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_kamar');
            $table->date('tgl_checkin');
            $table->date('tgl_checkout');
            $table->unsignedTinyInteger('jumlah_tamu');
            $table->decimal('harga_kamar_per_malam', 12, 2);
            $table->decimal('total_harga', 12, 2);
            $table->enum('status', ['menunggu_pembayaran', 'terkonfirmasi', 'check_in', 'check_out', 'batal'])->default('menunggu_pembayaran');
            $table->dateTime('batas_bayar');
            $table->enum('dibatalkan_oleh', ['user', 'admin', 'sistem'])->nullable();
            $table->string('alasan_batal', 255)->nullable();
            $table->dateTime('waktu_checkin')->nullable();
            $table->dateTime('waktu_checkout')->nullable();
            $table->timestamps();

            $table->index(['id_kamar', 'tgl_checkin', 'tgl_checkout'], 'idx_reservasi_kamar_tanggal');
            $table->index(['status', 'batas_bayar'], 'idx_reservasi_status_batas');

            $table->foreign('id_pengguna', 'fk_reservasi_pengguna')
                ->references('id_pengguna')->on('pengguna')
                ->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_kamar', 'fk_reservasi_kamar')
                ->references('id_kamar')->on('kamar')
                ->onDelete('restrict')->onUpdate('cascade');
        });

        // D3/D4: detail_layanan_reservasi
        Schema::create('detail_layanan_reservasi', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_reservasi');
            $table->unsignedInteger('id_layanan');
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 12, 2);

            $table->unique(['id_reservasi', 'id_layanan'], 'uq_detail_reservasi_layanan');

            $table->foreign('id_reservasi', 'fk_detail_reservasi')
                ->references('id_reservasi')->on('reservasi')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_layanan', 'fk_detail_layanan')
                ->references('id_layanan')->on('layanan_tambahan')
                ->onDelete('restrict')->onUpdate('cascade');
        });

        // D5: pembayaran
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_reservasi');
            $table->unsignedInteger('id_rekening');
            $table->decimal('jumlah_tagihan', 12, 2);
            $table->decimal('jumlah_transfer', 12, 2);
            $table->string('nama_pengirim', 100);
            $table->date('tgl_transfer');
            $table->string('path_bukti', 255);
            $table->enum('status', ['menunggu_verifikasi', 'diterima', 'ditolak'])->default('menunggu_verifikasi');
            $table->timestamp('created_at')->useCurrent();

            $table->index('status', 'idx_bayar_status');

            $table->foreign('id_reservasi', 'fk_bayar_reservasi')
                ->references('id_reservasi')->on('reservasi')
                ->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_rekening', 'fk_bayar_rekening')
                ->references('id_rekening')->on('rekening_hotel')
                ->onDelete('restrict')->onUpdate('cascade');
        });

        // D5: riwayat_verifikasi
        Schema::create('riwayat_verifikasi', function (Blueprint $table) {
            $table->increments('id_riwayat');
            $table->unsignedInteger('id_pembayaran');
            $table->unsignedInteger('id_admin');
            $table->enum('keputusan', ['diterima', 'ditolak']);
            $table->string('alasan', 255)->nullable();
            $table->timestamp('waktu_verifikasi')->useCurrent();

            $table->foreign('id_pembayaran', 'fk_riwayat_pembayaran')
                ->references('id_pembayaran')->on('pembayaran')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_admin', 'fk_riwayat_admin')
                ->references('id_pengguna')->on('pengguna')
                ->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_verifikasi');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('detail_layanan_reservasi');
        Schema::dropIfExists('reservasi');
        Schema::dropIfExists('rekening_hotel');
        Schema::dropIfExists('layanan_tambahan');
        Schema::dropIfExists('kamar');
        Schema::dropIfExists('foto_kamar');
        Schema::dropIfExists('tipe_kamar_fasilitas');
        Schema::dropIfExists('fasilitas');
        Schema::dropIfExists('tipe_kamar');
        Schema::dropIfExists('pengguna');
    }
};
