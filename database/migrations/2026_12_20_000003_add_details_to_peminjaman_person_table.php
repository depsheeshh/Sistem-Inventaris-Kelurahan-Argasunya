<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman_person', function (Blueprint $table) {
            $table->string('kode_booking', 30)->nullable()->unique()->after('id');
            $table->string('kategori_peminjam', 30)->default('masyarakat')->after('nama_peminjam');
            $table->string('alamat', 255)->nullable()->after('kontak');
            $table->string('keperluan', 255)->nullable()->after('alamat');
            $table->date('rencana_kembali')->nullable()->after('tanggal_pinjam');
            $table->text('catatan')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman_person', function (Blueprint $table) {
            $table->dropUnique(['kode_booking']);
            $table->dropColumn(['kode_booking', 'kategori_peminjam', 'alamat', 'keperluan', 'rencana_kembali', 'catatan']);
        });
    }
};
