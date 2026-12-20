@extends('layouts.app')
@section('title','Peminjaman Perorangan - APLIKASI SARPRAS')
@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <div class="page-title">Peminjaman Perorangan &amp; Masyarakat</div>
        <p class="page-subtitle mb-0">Kelola transaksi peminjaman oleh pegawai perorangan maupun warga/luar kantor</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <a href="{{ route('peminjaman-person.export.pdf', request()->query()) }}" class="btn btn-outline-danger" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
        @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPeminjamanPersonModal">
            <i class="bi bi-plus-circle me-2"></i>Tambah Peminjaman
        </button>
        @else
        <span class="badge bg-info text-dark px-3 py-2" style="font-size:0.8rem;">
            <i class="bi bi-eye me-1"></i> Mode Pemantauan
        </span>
        @endif
    </div>
</div>

{{-- Filter Bar --}}
<div class="card shadow-sm mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('peminjaman-person.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label>Cari Kode / Nama / Barang</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="PJM-..., nama, HP, barang...">
            </div>
            <div class="col-md-2">
                <label>Kategori</label>
                <select name="kategori_peminjam" class="form-select">
                    <option value="">Semua</option>
                    <option value="masyarakat" {{ request('kategori_peminjam') === 'masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                    <option value="internal" {{ request('kategori_peminjam') === 'internal' ? 'selected' : '' }}>Internal Kantor</option>
                </select>
            </div>
            <div class="col-md-2">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2">
                <label>Dari Tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label>Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100" title="Filter"><i class="bi bi-search"></i></button>
                @if(request()->hasAny(['q', 'kategori_peminjam', 'status', 'dari', 'sampai', 'terlambat']))
                    <a href="{{ route('peminjaman-person.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Peminjam</th>
                        <th>Barang &amp; Keperluan</th>
                        <th>Jml</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Dokumen / Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                    <tr class="{{ $p->isTerlambat() ? 'table-danger' : '' }}">
                        <td>{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($p->foto_peminjam)
                                    <img src="{{ Storage::url($p->foto_peminjam) }}"
                                         alt="Foto {{ $p->nama_peminjam }}"
                                         style="width:44px;height:44px;object-fit:cover;border-radius:50%;cursor:pointer;border:2px solid #dee2e6;flex-shrink:0;"
                                         data-bs-toggle="modal"
                                         data-bs-target="#fotoPeminjamModal{{ $p->id }}">
                                @else
                                    <div style="width:44px;height:44px;background:#f1f3f5;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid #dee2e6;flex-shrink:0;">
                                        <i class="bi bi-person text-muted"></i>
                                    </div>
                                @endif
                                <div>
                                    @if($p->kode_booking)
                                        <span class="badge bg-light text-primary border" style="font-size:0.7rem;">{{ $p->kode_booking }}</span>
                                    @endif
                                    <span class="badge {{ $p->kategori_peminjam === 'internal' ? 'bg-info-subtle text-info' : 'bg-warning-subtle text-dark' }}" style="font-size:0.7rem;">
                                        {{ $p->kategori_peminjam === 'internal' ? 'Internal' : 'Masyarakat' }}
                                    </span>
                                    <div class="fw-semibold">{{ $p->nama_peminjam }}</div>
                                    <small class="text-muted">
                                        {{ $p->kontak ?? '-' }}
                                        @if($p->alamat) &bull; {{ Str::limit($p->alamat, 35) }} @endif
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $p->inventaris->nama ?? '-' }}</span>
                            @if($p->keperluan)
                                <br><small class="text-muted">{{ $p->keperluan }}</small>
                            @endif
                            @if($p->catatan)
                                <br><small class="text-danger"><i class="bi bi-chat-left-text me-1"></i>{{ $p->catatan }}</small>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $p->jumlah_pinjam }}</td>
                        <td class="small">
                            <div><strong>Pinjam:</strong> {{ $p->tanggal_pinjam }}</div>
                            @if($p->rencana_kembali)
                                <div><strong>Rencana:</strong> {{ $p->rencana_kembali }}</div>
                            @endif
                            @if($p->tanggal_kembali)
                                <div class="text-success"><strong>Kembali:</strong> {{ $p->tanggal_kembali }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge
                                @if($p->status=='pending') bg-warning text-dark
                                @elseif($p->status=='disetujui') bg-success
                                @elseif($p->status=='ditolak') bg-danger
                                @elseif($p->status=='dikembalikan') bg-secondary
                                @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                            @if($p->isTerlambat())
                                <br><span class="badge bg-danger mt-1"><i class="bi bi-clock-history me-1"></i>Terlambat {{ $p->hariTerlambat() }} hr</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                @if($p->whatsappUrl())
                                    <a href="{{ $p->whatsappUrl() }}" target="_blank" class="btn btn-sm btn-outline-success" title="Hubungi via WhatsApp">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                @endif
                                <a href="{{ route('peminjaman-person.bukti', $p->id) }}" target="_blank" class="btn btn-sm btn-outline-danger" title="Cetak Surat Bukti PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>

                                @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
                                    @if($p->status == 'pending')
                                        <form method="POST" action="/peminjaman-person/{{ $p->id }}" class="d-inline">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit" class="btn btn-sm btn-success" title="Setujui">
                                                <i class="bi bi-check-lg"></i> Setujui
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#tolakPersonModal{{ $p->id }}" title="Tolak">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    @elseif($p->status == 'disetujui')
                                        <form method="POST" action="/peminjaman-person/{{ $p->id }}" class="d-inline" onsubmit="return confirm('Konfirmasi barang sudah dikembalikan?');">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="dikembalikan">
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="bi bi-arrow-return-left me-1"></i>Kembalikan
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            Belum ada data peminjaman perorangan yang sesuai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($peminjaman as $p)
    @if($p->foto_peminjam)
    <div class="modal fade" id="fotoPeminjamModal{{ $p->id }}" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-person-circle me-2"></i>{{ $p->nama_peminjam }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-center p-3">
            <img src="{{ Storage::url($p->foto_peminjam) }}" alt="Foto {{ $p->nama_peminjam }}" class="img-fluid rounded shadow" style="max-height:320px;object-fit:cover;">
            <p class="mt-3 fw-semibold mb-1">{{ $p->nama_peminjam }}</p>
            @if($p->kontak)<p class="text-muted small mb-0">{{ $p->kontak }}</p>@endif
            @if($p->alamat)<p class="text-muted small">{{ $p->alamat }}</p>@endif
          </div>
        </div>
      </div>
    </div>
    @endif

    @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']) && $p->status === 'pending')
    <div class="modal fade" id="tolakPersonModal{{ $p->id }}" tabindex="-1">
      <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h6 class="modal-title"><i class="bi bi-x-circle me-1"></i>Tolak Pengajuan</h6>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <form method="POST" action="/peminjaman-person/{{ $p->id }}">
              @csrf @method('PUT')
              <input type="hidden" name="status" value="ditolak">
              <div class="mb-3">
                <label>Alasan Penolakan (opsional)</label>
                <textarea name="catatan" rows="2" class="form-control" placeholder="Akan terlihat oleh peminjam di halaman Cek Status"></textarea>
              </div>
              <button type="submit" class="btn btn-danger w-100">Konfirmasi Tolak</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    @endif
@endforeach

<div class="mt-3 d-flex justify-content-center">
    {{ $peminjaman->links() }}
</div>

@if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
<div class="modal fade" id="createPeminjamanPersonModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Peminjaman Perorangan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        @if($inventaris->isEmpty())
            <div class="alert alert-warning mb-0">
                <i class="bi bi-exclamation-triangle me-2"></i>Belum ada barang dengan stok tersedia untuk dipinjam.
            </div>
        @else
        <form method="POST" action="/peminjaman-person" enctype="multipart/form-data">
          @csrf
          <div class="row g-3">
              <div class="col-md-6">
                <label>Nama Peminjam</label>
                <input type="text" name="nama_peminjam" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label>Kategori Peminjam</label>
                <select name="kategori_peminjam" class="form-select" required>
                    <option value="masyarakat">Masyarakat / Luar Kantor</option>
                    <option value="internal">Pegawai / Internal Kantor</option>
                </select>
              </div>
              <div class="col-md-6">
                <label>Kontak / No. WA (opsional)</label>
                <input type="text" name="kontak" class="form-control" placeholder="0812...">
              </div>
              <div class="col-md-6">
                <label>Alamat / RT-RW / Instansi (opsional)</label>
                <input type="text" name="alamat" class="form-control" placeholder="RT 01 / RW 02 Kel. Argasunya">
              </div>
              <div class="col-md-8">
                <label>Barang</label>
                <select name="inventaris_id" id="personInventarisSelect" class="form-select" required>
                  @foreach($inventaris as $item)
                    <option value="{{ $item->id }}" data-stok="{{ $item->jumlah }}">
                      {{ $item->kode_barang ? '['.$item->kode_barang.'] ' : '' }}{{ $item->nama }} - Stok: {{ $item->jumlah }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label>Jumlah <span class="text-muted" id="personStokHint"></span></label>
                <input type="number" name="jumlah_pinjam" id="personJumlahInput" class="form-control" min="1" max="{{ $inventaris->first()->jumlah ?? 1 }}" value="1" required>
              </div>
              <div class="col-md-6">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label>Rencana Tanggal Kembali</label>
                <input type="date" name="rencana_kembali" value="{{ date('Y-m-d', strtotime('+2 days')) }}" class="form-control">
              </div>
              <div class="col-12">
                <label>Keperluan (opsional)</label>
                <input type="text" name="keperluan" class="form-control" placeholder="Contoh: Kegiatan rapat warga RW 04">
              </div>
              <div class="col-12">
                <label>Foto Peminjam <span class="text-muted">(opsional)</span></label>
                <input type="file" name="foto_peminjam" class="form-control" accept="image/*">
              </div>
          </div>
          <button type="submit" class="btn btn-primary w-100 mt-3">Submit Request</button>
        </form>
        @endif
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('personInventarisSelect');
    const input  = document.getElementById('personJumlahInput');
    const hint   = document.getElementById('personStokHint');
    if (!select || !input) return;

    function syncMaxStok() {
        const stok = parseInt(select.options[select.selectedIndex]?.dataset.stok || '1', 10);
        input.max = stok;
        if (parseInt(input.value, 10) > stok) input.value = stok;
        if (hint) hint.textContent = `(maks. ${stok})`;
    }
    select.addEventListener('change', syncMaxStok);
    syncMaxStok();
});
</script>
@endif

@endsection
