@extends('layouts.app')
@section('title','Peminjaman Ruangan - APLIKASI SARPRAS')
@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <div class="page-title">Peminjaman Barang Ruangan</div>
        <p class="page-subtitle mb-0">Kelola transaksi peminjaman barang untuk kebutuhan ruangan kantor kelurahan</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <a href="{{ route('peminjaman.export.pdf', request()->query()) }}" class="btn btn-outline-danger" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
        @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPeminjamanModal">
            <i class="bi bi-plus-circle me-2"></i>Request Peminjaman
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
        <form method="GET" action="{{ route('peminjaman.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label>Cari Barang / Keperluan</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari barang, ruangan...">
            </div>
            <div class="col-md-2">
                <label>Ruangan</label>
                <select name="ruangan_id" class="form-select">
                    <option value="">Semua Ruangan</option>
                    @foreach($ruangan as $r)
                        <option value="{{ $r->id }}" {{ request('ruangan_id') == $r->id ? 'selected' : '' }}>{{ $r->nama }}</option>
                    @endforeach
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
                @if(request()->hasAny(['q', 'ruangan_id', 'status', 'dari', 'sampai', 'terlambat']))
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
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
                        <th>Barang &amp; Keperluan</th>
                        <th>Ruangan</th>
                        <th>Petugas</th>
                        <th>Jml</th>
                        <th>Jadwal Pinjam</th>
                        <th>Status</th>
                        @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
                        <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                    <tr class="{{ $p->isTerlambat() ? 'table-danger' : '' }}">
                        <td>{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}</td>
                        <td>
                            <span class="fw-semibold">{{ $p->inventaris->nama ?? '-' }}</span>
                            @if($p->keperluan)
                                <br><small class="text-muted">{{ $p->keperluan }}</small>
                            @endif
                            @if($p->catatan)
                                <br><small class="text-danger"><i class="bi bi-chat-left-text me-1"></i>{{ $p->catatan }}</small>
                            @endif
                        </td>
                        <td>{{ $p->ruangan->nama ?? '-' }}</td>
                        <td>{{ $p->user->nama ?? $p->user->username ?? '-' }}</td>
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
                                @else bg-secondary @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                            @if($p->isTerlambat())
                                <br><span class="badge bg-danger mt-1"><i class="bi bi-clock-history me-1"></i>Terlambat {{ $p->hariTerlambat() }} hr</span>
                            @endif
                        </td>
                        @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
                        <td class="text-nowrap">
                            @if($p->status == 'pending')
                                <form method="POST" action="/peminjaman/{{ $p->id }}" class="d-inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="btn btn-sm btn-success" title="Setujui Peminjaman">
                                        <i class="bi bi-check-lg"></i> Setujui
                                    </button>
                                </form>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#tolakRuanganModal{{ $p->id }}" title="Tolak">
                                    <i class="bi bi-x-lg"></i> Tolak
                                </button>
                            @elseif($p->status == 'disetujui')
                                <form method="POST" action="/peminjaman/{{ $p->id }}" class="d-inline" onsubmit="return confirm('Konfirmasi barang sudah dikembalikan ke gudang?');">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="dikembalikan">
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="bi bi-arrow-return-left me-1"></i>Kembalikan
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">Transaksi selesai</span>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ Auth::user()->hasAnyRole(['Admin', 'Petugas']) ? 8 : 7 }}" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            Belum ada data peminjaman ruangan yang sesuai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
    @foreach($peminjaman as $p)
        @if($p->status === 'pending')
        <div class="modal fade" id="tolakRuanganModal{{ $p->id }}" tabindex="-1">
          <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header bg-danger text-white">
                <h6 class="modal-title"><i class="bi bi-x-circle me-1"></i>Tolak Peminjaman</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <form method="POST" action="/peminjaman/{{ $p->id }}">
                  @csrf @method('PUT')
                  <input type="hidden" name="status" value="ditolak">
                  <div class="mb-3">
                    <label>Alasan Penolakan (opsional)</label>
                    <textarea name="catatan" rows="2" class="form-control" placeholder="Contoh: Barang sedang digunakan kegiatan lain"></textarea>
                  </div>
                  <button type="submit" class="btn btn-danger w-100">Konfirmasi Tolak</button>
                </form>
              </div>
            </div>
          </div>
        </div>
        @endif
    @endforeach
@endif

<div class="mt-3 d-flex justify-content-center">
    {{ $peminjaman->links() }}
</div>

@if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
<div class="modal fade" id="createPeminjamanModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Request Peminjaman Ruangan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        @if($inventaris->isEmpty())
            <div class="alert alert-warning mb-0">
                <i class="bi bi-exclamation-triangle me-2"></i>Belum ada barang dengan stok tersedia untuk dipinjam.
            </div>
        @else
        <form method="POST" action="/peminjaman">
          @csrf
          <div class="mb-3">
            <label>Barang</label>
            <select name="inventaris_id" id="peminjamanInventarisSelect" class="form-select" required>
              @foreach($inventaris as $item)
                <option value="{{ $item->id }}" data-stok="{{ $item->jumlah }}">
                  {{ $item->kode_barang ? '['.$item->kode_barang.'] ' : '' }}{{ $item->nama }} - Stok: {{ $item->jumlah }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="row g-2 mb-3">
              <div class="col-md-5">
                <label>Jumlah <span class="text-muted" id="peminjamanStokHint"></span></label>
                <input type="number" name="jumlah_pinjam" id="peminjamanJumlahInput" class="form-control" min="1" max="{{ $inventaris->first()->jumlah ?? 1 }}" value="1" required>
              </div>
              <div class="col-md-7">
                <label>Ruangan</label>
                <select name="ruangan_id" class="form-select" required>
                  @foreach($ruangan as $r)
                    <option value="{{ $r->id }}">{{ $r->nama }}</option>
                  @endforeach
                </select>
              </div>
          </div>
          <div class="row g-2 mb-3">
              <div class="col-md-6">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label>Rencana Kembali</label>
                <input type="date" name="rencana_kembali" value="{{ date('Y-m-d', strtotime('+3 days')) }}" class="form-control">
              </div>
          </div>
          <div class="mb-3">
            <label>Keperluan <span class="text-muted">(opsional)</span></label>
            <input type="text" name="keperluan" class="form-control" placeholder="Contoh: Rapat koordinasi bulanan">
          </div>
          <button type="submit" class="btn btn-primary w-100">Submit Request</button>
        </form>
        @endif
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('peminjamanInventarisSelect');
    const input  = document.getElementById('peminjamanJumlahInput');
    const hint   = document.getElementById('peminjamanStokHint');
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
