<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'aktor',
        'aksi',
        'modul',
        'deskripsi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $aksi, string $modul, string $deskripsi, ?string $aktor = null): self
    {
        $user = auth()->user();

        return static::create([
            'user_id'   => $user?->id,
            'aktor'     => $aktor ?? ($user ? ($user->nama ?: $user->username) : 'Masyarakat / Publik'),
            'aksi'      => $aksi,
            'modul'     => $modul,
            'deskripsi' => $deskripsi,
        ]);
    }
}
