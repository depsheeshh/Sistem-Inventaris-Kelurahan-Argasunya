<?php

namespace Tests\Feature;

use App\Models\Inventaris;
use App\Models\PeminjamanPerson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portal_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Portal Inventaris');
    }

    public function test_public_booking_and_status_tracking_flow(): void
    {
        $barang = Inventaris::create([
            'kode_barang' => 'INV-0001',
            'nama'        => 'Kursi Lipat Kelurahan',
            'kategori'    => 'Perlengkapan Acara',
            'jumlah'      => 20,
            'kondisi'     => 'baik',
            'status'      => 'tersedia',
        ]);

        $response = $this->post('/ajukan-peminjaman', [
            'inventaris_id'     => $barang->id,
            'nama_peminjam'     => 'Budi Santoso',
            'kategori_peminjam' => 'masyarakat',
            'kontak'            => '081234567890',
            'alamat'            => 'RT 02 / RW 05 Kel. Argasunya',
            'keperluan'         => 'Rapat Karang Taruna',
            'jumlah_pinjam'     => 5,
            'tanggal_pinjam'    => now()->toDateString(),
            'rencana_kembali'   => now()->addDays(2)->toDateString(),
        ]);

        $response->assertRedirect(route('portal.index'));
        $response->assertSessionHas('booking_success');

        $peminjaman = PeminjamanPerson::first();
        $this->assertNotNull($peminjaman);
        $this->assertNotNull($peminjaman->kode_booking);
        $this->assertEquals('pending', $peminjaman->status);

        $statusResponse = $this->get('/cek-status?q=' . $peminjaman->kode_booking);
        $statusResponse->assertStatus(200);
        $statusResponse->assertSee('Budi Santoso');
        $statusResponse->assertSee('Kursi Lipat Kelurahan');
    }

    public function test_cek_status_page_returns_a_successful_response(): void
    {
        $response = $this->get('/cek-status');

        $response->assertStatus(200);
        $response->assertSee('Cek Status Pengajuan Peminjaman');
    }

    public function test_login_page_returns_a_successful_response(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_guest_is_redirected_from_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/inventaris')->assertRedirect(route('login'));
        $this->get('/manajemen-ruangan')->assertRedirect(route('login'));
        $this->get('/activity-logs')->assertRedirect(route('login'));
    }
}
