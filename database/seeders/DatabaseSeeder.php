<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RuanganSeeder::class,
        ]);

        // =====================================================================
        // Buat Role
        // =====================================================================
        $adminRole   = Role::create(['name' => 'Admin']);
        $petugasRole = Role::create(['name' => 'Petugas']);
        $lurahRole   = Role::create(['name' => 'Lurah']);

        // =====================================================================
        // Buat Permission
        // =====================================================================

        // Permission: Manajemen User (khusus Admin)
        $manageUsers = Permission::create(['name' => 'manage users']);

        // Permission: Inventaris
        $viewInventaris   = Permission::create(['name' => 'view inventaris']);
        $manageInventaris = Permission::create(['name' => 'manage inventaris']); // create, edit, delete

        // Permission: Peminjaman
        $viewPeminjaman   = Permission::create(['name' => 'view peminjaman']);
        $managePeminjaman = Permission::create(['name' => 'manage peminjaman']); // create, update status

        // Permission: Laporan / Monitoring
        $viewLaporan   = Permission::create(['name' => 'view laporan']);
        $exportLaporan = Permission::create(['name' => 'export laporan']);

        // =====================================================================
        // Assign Permission ke Role
        // =====================================================================

        // Admin: semua permission
        $adminRole->givePermissionTo([
            $manageUsers,
            $viewInventaris, $manageInventaris,
            $viewPeminjaman, $managePeminjaman,
            $viewLaporan, $exportLaporan,
        ]);

        // Petugas Inventaris: bisa kelola inventaris & peminjaman, tapi tidak manage users
        $petugasRole->givePermissionTo([
            $viewInventaris, $manageInventaris,
            $viewPeminjaman, $managePeminjaman,
            $exportLaporan,
        ]);

        // Lurah: monitoring view only, tidak bisa CRUD
        $lurahRole->givePermissionTo([
            $viewInventaris,
            $viewPeminjaman,
            $viewLaporan,
            $exportLaporan,
        ]);

        // =====================================================================
        // Buat User Default
        // =====================================================================

        // Admin
        $adminUser = User::create([
            'username' => 'Admin',
            'nama'     => 'Administrator Sistem',
            'password' => bcrypt('Admin12345'),
            'foto'     => null,
        ]);
        $adminUser->assignRole('Admin');

        // Petugas Inventaris
        $petugasUser = User::create([
            'username' => 'Petugas',
            'nama'     => 'Petugas Inventaris',
            'password' => bcrypt('Petugas12345'),
            'foto'     => null,
        ]);
        $petugasUser->assignRole('Petugas');

        // Lurah
        $lurahUser = User::create([
            'username' => 'Lurah',
            'nama'     => 'Lurah Argasunya',
            'password' => bcrypt('Lurah12345'),
            'foto'     => null,
        ]);
        $lurahUser->assignRole('Lurah');
    }
}

