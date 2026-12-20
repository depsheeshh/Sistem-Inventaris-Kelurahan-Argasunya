<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PeminjamanPerson extends Model
{
    protected $table = 'peminjaman_person';

    protected $fillable = [
        'kode_booking',
        'inventaris_id',
        'nama_peminjam',
        'kategori_peminjam',
        'kontak',
        'alamat',
        'keperluan',
        'foto_peminjam',
        'jumlah_pinjam',
        'tanggal_pinjam',
        'rencana_kembali',
        'tanggal_kembali',
        'status',
        'catatan',
    ];

    public static function generateKodeBooking(): string
    {
        $prefix = 'PJM-' . date('Ymd') . '-';
        $countToday = static::where('kode_booking', 'like', $prefix . '%')->count();
        $next = $countToday + 1;

        do {
            $kode = $prefix . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $next++;
        } while (static::where('kode_booking', $kode)->exists());

        return $kode;
    }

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

    /**
     * Format link WhatsApp untuk memudahkan petugas menghubungi peminjam.
     */
    public function whatsappUrl(): ?string
    {
        if (!$this->kontak) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $this->kontak);
        if (!$digits || strlen($digits) < 9) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }

        $barang = $this->inventaris?->nama ?? 'barang inventaris';
        $pesan = "Halo {$this->nama_peminjam}, kami dari Petugas Inventaris Kelurahan Argasunya terkait peminjaman {$barang} ({$this->jumlah_pinjam} unit" . ($this->kode_booking ? ", kode {$this->kode_booking}" : '') . ').';

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($pesan);
    }

    public function inventaris()
    {
        return $this->belongsTo(Inventaris::class);
    }
}
