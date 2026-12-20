@extends('layouts.app')
@section('title','Inventaris Kelurahan - APLIKASI SARPRAS')
@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <div class="page-title">Inventaris Kelurahan</div>
        <p class="page-subtitle mb-0">Data barang sarana dan prasarana di Gudang Kelurahan Argasunya</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <a href="{{ route('inventaris.export.pdf', request()->query()) }}" class="btn btn-outline-danger" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
        @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createInventarisModal">
            <i class="bi bi-plus-circle me-2"></i>Tambah Barang
        </button>
        @else
        <span class="badge bg-info text-dark px-3 py-2" style="font-size:0.8rem;">
            <i class="bi bi-eye me-1"></i> Mode Pemantauan
        </span>
        @endif
    </div>
</div>

{{-- Filter & Pencarian --}}
<div class="card shadow-sm mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('inventaris.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label>Cari Nama / Kode</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Ketik nama atau kode barang...">
            </div>
            <div class="col-md-3">
                <label>Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>Kondisi</label>
                <select name="kondisi" class="form-select">
                    <option value="">Semua</option>
                    <option value="baik" {{ request('kondisi') === 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak" {{ request('kondisi') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="hilang" {{ request('kondisi') === 'hilang' ? 'selected' : '' }}>Hilang</option>
                </select>
            </div>
            <div class="col-md-2">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="habis" {{ request('status') === 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100" title="Filter"><i class="bi bi-search"></i></button>
                @if(request()->hasAny(['q', 'kategori', 'kondisi', 'status']))
                    <a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr>
                    <th>#</th>
                    <th>Foto</th>
                    <th>Kode &amp; Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
                    <th>Aksi</th>
                    @endif
                </tr></thead>
                <tbody>
                    @forelse($inventaris as $item)
                    <tr>
                        <td>{{ ($inventaris->currentPage() - 1) * $inventaris->perPage() + $loop->iteration }}</td>
                        <td>
                            @if($item->foto)
                                <img src="{{ Storage::url($item->foto) }}"
                                     alt="Foto {{ $item->nama }}"
                                     style="width:52px;height:52px;object-fit:cover;border-radius:8px;cursor:pointer;"
                                     data-bs-toggle="modal"
                                     data-bs-target="#fotoModal{{ $item->id }}">
                            @else
                                <div style="width:52px;height:52px;background:#f1f3f5;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                    <i class="bi bi-image text-muted" style="font-size:1.4rem;"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($item->kode_barang)
                                <span class="badge bg-light text-primary border mb-1">{{ $item->kode_barang }}</span><br>
                            @endif
                            <span class="fw-semibold">{{ $item->nama }}</span>
                            @if($item->deskripsi)
                                <br><small class="text-muted">{{ Str::limit($item->deskripsi, 60) }}</small>
                            @endif
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $item->kategori ?? 'Umum' }}</span></td>
                        <td class="fw-semibold">{{ $item->jumlah }}</td>
                        <td>
                            <span class="badge {{ $item->kondisi === 'baik' ? 'bg-info-subtle text-info' : ($item->kondisi === 'rusak' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger') }}">
                                {{ ucfirst($item->kondisi) }}
                            </span>
                        </td>
                        <td>
                          @if($item->status == 'tersedia')
                              <span class="badge bg-success">
                                  <i class="bi bi-check-circle me-1"></i> Tersedia
                              </span>
                          @elseif($item->status == 'habis')
                              <span class="badge bg-danger">
                                  <i class="bi bi-x-circle me-1"></i> Habis
                              </span>
                          @else
                              <span class="badge bg-warning text-dark">{{ ucfirst($item->status) }}</span>
                          @endif
                        </td>
                        @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
                        <td class="text-nowrap">
                            <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editInventarisModal{{ $item->id }}">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </button>
                            <form action="/inventaris/{{ $item->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus barang ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i> Hapus</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ Auth::user()->hasAnyRole(['Admin', 'Petugas']) ? 8 : 7 }}" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            Belum ada data barang inventaris yang sesuai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($inventaris as $item)
    @if($item->foto)
    <div class="modal fade" id="fotoModal{{ $item->id }}" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-image me-2"></i>{{ $item->nama }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-center p-2">
            <img src="{{ Storage::url($item->foto) }}" alt="Foto {{ $item->nama }}" class="img-fluid rounded" style="max-height:400px;">
          </div>
        </div>
      </div>
    </div>
    @endif

    @if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
    <div class="modal fade" id="editInventarisModal{{ $item->id }}" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h5 class="modal-title"><i class="bi bi-pencil-fill me-2"></i>Edit Inventaris</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <form method="POST" action="/inventaris/{{ $item->id }}" enctype="multipart/form-data">
              @csrf @method('PUT')
              <div class="row g-2 mb-3">
                  <div class="col-md-5">
                      <label>Kode Barang</label>
                      <input type="text" name="kode_barang" value="{{ $item->kode_barang }}" class="form-control" placeholder="Otomatis jika kosong">
                  </div>
                  <div class="col-md-7">
                      <label>Kategori</label>
                      <select name="kategori" class="form-select">
                          @foreach($kategoriList as $kat)
                              <option value="{{ $kat }}" {{ ($item->kategori ?? 'Lainnya') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                          @endforeach
                      </select>
                  </div>
              </div>
              <div class="mb-3"><label>Nama Barang</label><input type="text" name="nama" value="{{ $item->nama }}" class="form-control" required></div>
              <div class="mb-3"><label>Deskripsi / Spesifikasi</label><textarea name="deskripsi" rows="2" class="form-control" placeholder="Opsional: merk, warna, lokasi penyimpanan...">{{ $item->deskripsi }}</textarea></div>
              <div class="row g-2 mb-3">
                  <div class="col-md-6"><label>Jumlah Stok</label><input type="number" name="jumlah" value="{{ $item->jumlah }}" min="0" class="form-control" required></div>
                  <div class="col-md-6">
                    <label>Kondisi</label>
                    <select name="kondisi" class="form-select" required>
                      <option value="baik" {{ $item->kondisi=='baik'?'selected':'' }}>Baik</option>
                      <option value="rusak" {{ $item->kondisi=='rusak'?'selected':'' }}>Rusak</option>
                      <option value="hilang" {{ $item->kondisi=='hilang'?'selected':'' }}>Hilang</option>
                    </select>
                  </div>
              </div>
              <div class="mb-3">
                <label>Foto Barang <span class="text-muted">(kosongkan jika tidak diubah)</span></label>
                @if($item->foto)
                  <div class="mb-2">
                    <img src="{{ Storage::url($item->foto) }}" alt="Foto saat ini" style="height:80px;border-radius:8px;object-fit:cover;">
                  </div>
                @endif
                <input type="file" name="foto" class="form-control" accept="image/*">
              </div>
              <button type="submit" class="btn btn-warning w-100">Update Inventaris</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    @endif
@endforeach

<div class="mt-3 d-flex justify-content-center">
    {{ $inventaris->links() }}
</div>

@if(Auth::user()->hasAnyRole(['Admin', 'Petugas']))
<div class="modal fade" id="createInventarisModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Barang Inventaris</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="/inventaris" enctype="multipart/form-data">
          @csrf
          <div class="row g-2 mb-3">
              <div class="col-md-5">
                  <label>Kode Barang</label>
                  <input type="text" name="kode_barang" class="form-control" placeholder="Otomatis (INV-0001)">
              </div>
              <div class="col-md-7">
                  <label>Kategori</label>
                  <select name="kategori" class="form-select">
                      @foreach($kategoriList as $kat)
                          <option value="{{ $kat }}">{{ $kat }}</option>
                      @endforeach
                  </select>
              </div>
          </div>
          <div class="mb-3"><label>Nama Barang</label><input type="text" name="nama" class="form-control" required placeholder="Contoh: Proyektor Epson EB-X51"></div>
          <div class="mb-3"><label>Deskripsi / Spesifikasi <span class="text-muted">(opsional)</span></label><textarea name="deskripsi" rows="2" class="form-control" placeholder="Merk, warna, catatan penyimpanan..."></textarea></div>
          <div class="row g-2 mb-3">
              <div class="col-md-6"><label>Jumlah Stok</label><input type="number" name="jumlah" min="0" value="1" class="form-control" required></div>
              <div class="col-md-6">
                <label>Kondisi</label>
                <select name="kondisi" class="form-select" required>
                  <option value="baik">Baik</option>
                  <option value="rusak">Rusak</option>
                  <option value="hilang">Hilang</option>
                </select>
              </div>
          </div>
          <div class="mb-3">
            <label>Foto Barang <span class="text-muted">(opsional)</span></label>
            <input type="file" name="foto" class="form-control" accept="image/*">
          </div>
          <button type="submit" class="btn btn-primary w-100">Simpan Inventaris</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endif
@endsection
