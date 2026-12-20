@extends('layouts.app')
@section('title','Peminjaman Barang - APLIKASI SARPRAS')
@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <div class="page-title">Peminjaman Barang</div>
        <p class="page-subtitle mb-0">Kelola transaksi peminjaman barang dari Gudang</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <a href="{{ route('peminjaman.export.pdf') }}" class="btn btn-outline-danger" target="_blank">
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

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th><th>Barang</th><th>Ruangan</th><th>User</th>
                    <th>Jumlah</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th>
                    @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
                    <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman as $p)
                <tr>
                    <td>{{ ($peminjaman->currentPage() - 1) * 10 + $loop->iteration }}</td>
                    <td>{{ $p->inventaris->nama }}</td>
                    <td>{{ $p->ruangan->nama }}</td>
                    <td>{{ $p->user->nama ?? $p->user->username }}</td>
                    <td>{{ $p->jumlah_pinjam }}</td>
                    <td>{{ $p->tanggal_pinjam }}</td>
                    <td>{{ $p->tanggal_kembali ?? '-' }}</td>
                    <td>
                        <span class="badge
                            @if($p->status=='pending') bg-warning
                            @elseif($p->status=='disetujui') bg-success
                            @elseif($p->status=='ditolak') bg-danger
                            @else bg-secondary @endif">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
                    <td>
                        @if($p->status == 'pending')
                            <form method="POST" action="/peminjaman/{{ $p->id }}">
                                @csrf @method('PUT')
                                <select name="status" class="form-select form-select-sm d-inline w-auto">
                                    <option value="disetujui">Setujui</option>
                                    <option value="ditolak">Tolak</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Update</button>
                            </form>
                        @elseif($p->status == 'disetujui')
                            <form method="POST" action="/peminjaman/{{ $p->id }}">
                                @csrf @method('PUT')
                                <select name="status" class="form-select form-select-sm d-inline w-auto">
                                    <option value="dikembalikan">Kembalikan</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Update</button>
                            </form>
                        @else
                            <span class="text-muted">Transaksi selesai</span>
                        @endif
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-3 d-flex justify-content-center">
    {{ $peminjaman->links() }}
</div>

@if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
<!-- Modal Request -->
<div class="modal fade" id="createPeminjamanModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Request Peminjaman</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="/peminjaman">
          @csrf
          <div class="mb-3">
            <label>Barang</label>
            <select name="inventaris_id" class="form-select" required>
              @foreach($inventaris as $item)
                <option value="{{ $item->id }}">
                  {{ $item->nama }} - Stok: {{ $item->jumlah }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label>Jumlah Pinjam</label>
            <input type="number" name="jumlah_pinjam" class="form-control" min="1" max="{{ $item->jumlah ?? 1 }}" required>
          </div>
          <div class="mb-3">
            <label>Ruangan</label>
            <select name="ruangan_id" class="form-select" required>
              @foreach($ruangan as $r)
                <option value="{{ $r->id }}">{{ $r->nama }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Submit Request</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endif

@endsection

