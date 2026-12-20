<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    use HasFactory;

    protected $table = 'inventaris';

    public const KATEGORI_LIST = [
        'Elektronik',
        'Furnitur',
        'Perlengkapan Acara',
        'ATK & Kantor',
        'Kendaraan & Operasional',
        'Lainnya',
    ];

    protected $fillable = [
        'kode_barang',
        'nama',
        'kategori',
        'deskripsi',
        'jumlah',
        'kondisi',
        'status',
        'foto',
    ];

    public static function generateKodeBarang(): string
    {
        $lastId = (int) static::max('id');
        $next = $lastId + 1;

        do {
            $kode = 'INV-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (static::where('kode_barang', $kode)->exists());

        return $kode;
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function peminjamanPerson()
    {
        return $this->hasMany(PeminjamanPerson::class);
    }
}
