<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'inventaris_id',
        'ruangan_id',
        'user_id',
        'jumlah_pinjam',
        'tanggal_pinjam',
        'rencana_kembali',
        'tanggal_kembali',
        'keperluan',
        'status',
        'catatan',
    ];

    public function isTerlambat(): bool
    {
        if ($this->status !== 'disetujui' || !$this->rencana_kembali) {
            return false;
        }

        return Carbon::parse($this->rencana_kembali)->endOfDay()->isPast();
    }

    public function hariTerlambat(): int
    {
        if (!$this->isTerlambat()) {
            return 0;
        }

        return (int) Carbon::parse($this->rencana_kembali)->startOfDay()->diffInDays(now()->startOfDay());
    }

    public function inventaris()
    {
        return $this->belongsTo(Inventaris::class);
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
