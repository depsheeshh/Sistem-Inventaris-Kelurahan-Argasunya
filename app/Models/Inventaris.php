<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    use HasFactory;

    // Nama tabel (opsional, kalau migrasi pakai 'inventaris' singular)
    protected $table = 'inventaris';

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama',
        'jumlah',
        'kondisi',
        'status',
        'foto',
    ];

    // Relasi ke peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}

