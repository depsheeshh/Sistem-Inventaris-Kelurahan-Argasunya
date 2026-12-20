@extends('layouts.app')
@section('title','Peminjaman Perorangan - APLIKASI SARPRAS')
@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <div class="page-title">Peminjaman Perorangan</div>
        <p class="page-subtitle mb-0">Kelola transaksi peminjaman barang oleh perorangan</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <a href="{{ route('peminjaman-person.export.pdf') }}" class="btn btn-outline-danger" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
        @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPeminjamanPersonModal">
            <i class="bi bi-plus-circle me-2"></i>Request Peminjaman
        </button>
        @else
        <span class="badge bg-info text-dark px-3 py-2" style="font-size:0.8rem;">
            <i class="bi bi-eye me-1"></i> Mode Pemantauan
        </span>
        @endif
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Barang</th>
                        <th>Foto Peminjam</th>
                        <th>Nama Peminjam</th>
                        <th>Kontak</th>
                        <th>Jumlah Pinjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
                        <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                    <tr>
                        <td>{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}</td>
                        <td>{{ $p->inventaris->nama ?? '-' }}</td>
                        <td>
                            @if($p->foto_peminjam)
                                <img src="{{ Storage::url($p->foto_peminjam) }}"
                                     alt="Foto {{ $p->nama_peminjam }}"
                                     style="width:52px;height:52px;object-fit:cover;border-radius:50%;cursor:pointer;border:2px solid #dee2e6;"
                                     data-bs-toggle="modal"
                                     data-bs-target="#fotoPeminjamModal{{ $p->id }}">
                            @else
                                <div style="width:52px;height:52px;background:#f1f3f5;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid #dee2e6;">
                                    <i class="bi bi-person text-muted" style="font-size:1.4rem;"></i>
                                </div>
                            @endif
                        </td>
                        <td>{{ $p->nama_peminjam }}</td>
                        <td>{{ $p->kontak ?? '-' }}</td>
                        <td>{{ $p->jumlah_pinjam }}</td>
                        <td>{{ $p->tanggal_pinjam }}</td>
                        <td>{{ $p->tanggal_kembali ?? '-' }}</td>
                        <td>
                            <span class="badge
                                @if($p->status=='pending') bg-warning text-dark
                                @elseif($p->status=='disetujui') bg-success
                                @elseif($p->status=='ditolak') bg-danger
                                @elseif($p->status=='dikembalikan') bg-secondary
                                @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
                        <td>
                            @if($p->status == 'pending')
                                <form method="POST" action="/peminjaman-person/{{ $p->id }}" class="d-flex gap-1 align-items-center">
                                    @csrf @method('PUT')
                                    <select name="status" class="form-select form-select-sm w-auto">
                                        <option value="disetujui">Setujui</option>
                                        <option value="ditolak">Tolak</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            @elseif($p->status == 'disetujui')
                                <form method="POST" action="/peminjaman-person/{{ $p->id }}" class="d-flex gap-1 align-items-center">
                                    @csrf @method('PUT')
                                    <select name="status" class="form-select form-select-sm w-auto">
                                        <option value="dikembalikan">Kembalikan</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            @else
                                <span class="text-muted small">Transaksi selesai</span>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ Auth::user()->hasAnyRole(['Admin', 'Petugas']) ? 10 : 9 }}" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            Belum ada data peminjaman perorangan.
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
    <!-- Modal Foto Peminjam -->
    <div class="modal fade" id="fotoPeminjamModal{{ $p->id }}" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-person-circle me-2"></i>{{ $p->nama_peminjam }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-center p-3">
            <img src="{{ Storage::url($p->foto_peminjam) }}" alt="Foto {{ $p->nama_peminjam }}" class="img-fluid rounded-circle shadow" style="max-width:280px;max-height:280px;object-fit:cover;">
            <p class="mt-3 fw-semibold mb-1">{{ $p->nama_peminjam }}</p>
            @if($p->kontak)<p class="text-muted small">{{ $p->kontak }}</p>@endif
          </div>
        </div>
      </div>
    </div>
    @endif
@endforeach

{{-- Pagination --}}
<div class="mt-3 d-flex justify-content-center">
    {{ $peminjaman->links() }}
</div>

@if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
<!-- Modal Request -->
<div class="modal fade" id="createPeminjamanPersonModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Request Peminjaman Perorangan</h5>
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
          <div class="mb-3">
            <label>Nama Peminjam</label>
            <input type="text" name="nama_peminjam" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Kontak (opsional)</label>
            <input type="text" name="kontak" class="form-control">
          </div>
          <div class="mb-3">
            <label>Foto Peminjam <span class="text-muted">(opsional)</span></label>
            <input type="file" name="foto_peminjam" class="form-control" accept="image/*">
            <small class="text-muted">Upload foto wajah peminjam agar mudah dikenali (JPG/PNG, maks 2MB)</small>
          </div>
          <div class="mb-3">
            <label>Barang</label>
            <select name="inventaris_id" id="personInventarisSelect" class="form-select" required>
              @foreach($inventaris as $item)
                <option value="{{ $item->id }}" data-stok="{{ $item->jumlah }}">
                  {{ $item->nama }} - Stok: {{ $item->jumlah }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label>Jumlah Pinjam <span class="text-muted" id="personStokHint"></span></label>
            <input type="number" name="jumlah_pinjam" id="personJumlahInput" class="form-control" min="1" max="{{ $inventaris->first()->jumlah ?? 1 }}" value="1" required>
          </div>
          <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" class="form-control" required>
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
