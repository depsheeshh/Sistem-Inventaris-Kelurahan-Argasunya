<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanPerson extends Model
{

    protected $table = 'peminjaman_person';
    protected $fillable = [
        'inventaris_id','nama_peminjam','kontak','foto_peminjam',
        'jumlah_pinjam','tanggal_pinjam','tanggal_kembali','status'
    ];

    public function inventaris()
    {
        return $this->belongsTo(Inventaris::class);
    }
}
