@extends('layouts.member')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-primary fw-bold">Dashboard Member</h2>

    <!-- ================= INFO TOKO ================= -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-4 p-3" style="background: linear-gradient(145deg, #e0d7f5, #fbe8f7);">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Info Toko Anda</h5>
                    @if($toko)
                        <a href="{{ route('member.toko.edit', $toko->id) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-gear-fill"></i> Kelola Toko
                        </a>
                    @else
                        <a href="{{ route('member.toko.create') }}" class="btn btn-success btn-sm">
                            <i class="bi bi-plus-lg"></i> Tambah Toko
                        </a>
                    @endif
                </div>

                @if($toko)
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            @if($toko->gambar)
                                <img src="{{ asset('storage/toko/' . $toko->gambar) }}"
                                     alt="Gambar Toko"
                                     class="rounded-4 shadow-sm"
                                     style="width:100%; height:180px; object-fit:cover;">
                            @else
                                <div class="border rounded-4 d-flex align-items-center justify-content-center"
                                     style="width:100%; height:180px; background:#f1f1f1;">
                                     <span class="text-muted">Belum ada gambar</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <p><strong>Nama Toko:</strong> {{ $toko->nama_toko }}</p>
                            <p><strong>Deskripsi:</strong> {{ $toko->deskripsi ?? '-' }}</p>
                            <p><strong>Kontak:</strong> {{ $toko->kontak_toko }}</p>
                            <p><strong>Alamat:</strong> {{ $toko->alamat ?? '-' }}</p>
                        </div>
                    </div>
                @else
                    <p class="text-center text-muted mb-0">Anda belum mengatur informasi toko.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- ================= PRODUK ================= -->
    @if($toko)
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-4 p-3" style="background: #f9f9ff;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Produk Toko Anda</h5>
                    <a href="{{ route('member.produk.create') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-lg"></i> Tambah Produk
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Deskripsi</th>
                                <th>Gambar</th>
                                <th width="150px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produk as $p)
                                <tr>
                                    <td>{{ $p->id }}</td>
                                    <td>{{ $p->nama_produk }}</td>
                                    <td>{{ $p->kategori }}</td>
                                    <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                    <td>{{ $p->stok }}</td>
                                    <td>{{ Str::limit($p->deskripsi, 50) }}</td>
                                    <td>
                                        @if($p->gambar)
                                            <img src="{{ asset('storage/produk/' . $p->gambar) }}"
                                                 alt="gambar"
                                                 class="rounded-3"
                                                 style="width:50px; height:50px; object-fit:cover;">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="d-flex gap-1">
                                        <a href="{{ route('member.produk.edit', $p->id) }}" class="btn btn-primary btn-sm">
                                            Edit
                                        </a>
                                        <form action="{{ route('member.produk.hapus', $p->id) }}"
                                              method="POST" onsubmit="return confirm('Yakin ingin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center text-muted">Belum ada produk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    h2 { font-weight: 700; }
    .card h5 { font-weight: 600; }
    .table th, .table td { vertical-align: middle; }
    .table-hover tbody tr:hover { background-color: #eef2ff; }
    .btn-sm { border-radius: 0.35rem; }
</style>
@endsection
