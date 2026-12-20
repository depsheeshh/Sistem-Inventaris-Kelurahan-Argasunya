<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            $table->string('kode_barang', 30)->nullable()->unique()->after('id');
            $table->string('kategori', 60)->nullable()->after('nama');
            $table->text('deskripsi')->nullable()->after('kategori');
        });
    }

    public function down(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            $table->dropUnique(['kode_barang']);
            $table->dropColumn(['kode_barang', 'kategori', 'deskripsi']);
        });
    }
};
