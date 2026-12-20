<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                // Nama barang
            $table->string('kode')->unique();      // Kode unik barang
            $table->integer('jumlah')->default(1); // Jumlah unit
            $table->enum('kondisi',['baik','rusak','hilang'])->default('baik');
            $table->enum('status',['tersedia','dipinjam','habis'])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventaris');
    }
};
