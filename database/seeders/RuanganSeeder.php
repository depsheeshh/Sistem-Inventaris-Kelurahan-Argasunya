<?php

namespace Database\Seeders;

use App\Models\Ruangan;
use Illuminate\Database\Seeder;

class RuanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ruangan::insert([
            ['nama'=>'Ruang Pelayanan','kode'=>'pelayanan'],
            ['nama'=>'Ruang Sekretariat','kode'=>'sekretariat'],
            ['nama'=>'Ruang Aula','kode'=>'aula'],
            ['nama'=>'Ruang Lurah','kode'=>'lurah'],
            ['nama'=>'Ruang Sekretaris','kode'=>'sekretaris'],
            ['nama'=>'Ruang Pemberdayaan','kode'=>'pemberdayaan'],
            ['nama'=>'Ruang Trantib','kode'=>'trantib'],
        ]);
    }
}
