@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
    
    .card-container { background: #ffffff; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: none; }
    .title-master { color: #2d3748; font-weight: 700; font-size: 1.5rem; margin: 0; }

    /* Tombol-Tombol Atas */
    .btn-tambah { background-color: #5d5fef !important; color: #ffffff !important; border: none; border-radius: 6px; padding: 8px 18px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-block; }
    .btn-kembali { border: 1px solid #5d5fef; color: #5d5fef !important; background: transparent; border-radius: 6px; padding: 8px 18px; font-weight: 600; font-size: 14px; text-decoration: none; margin-right: 10px; display: inline-block; }
    .btn-kembali:hover { background: #f0f0ff; }

    /* Search Bar */
    .search-wrapper { display: flex; gap: 0; margin-bottom: 25px; }
    .search-input { border: 1px solid #e2e8f0 !important; border-radius: 6px 0 0 6px !important; padding: 10px 15px; font-size: 14px; flex-grow: 1; }
    .btn-cari { background-color: #ffffff; border: 1px solid #e2e8f0 !important; border-left: none !important; color: #4a5568; padding: 0 25px; border-radius: 0 6px 6px 0 !important; font-weight: 600; font-size: 14px; }

    /* Tabel Custom */
    .table-custom { width: 100%; border-collapse: collapse; }
    .table-custom th { color: #4a5568; font-weight: 600; font-size: 14px; padding: 15px; border-bottom: 2px solid #edf2f7; text-align: left; }
    .table-custom tbody tr:nth-child(odd) { background-color: #ffffff; }
    .table-custom tbody tr:nth-child(even) { background-color: #f9fafb; }
    .table-custom td { padding: 15px; font-size: 14px; color: #2d3748; border-bottom: 1px solid #edf2f7; vertical-align: middle; }
    .kode-text { color: #5d5fef; font-weight: 700; }

    /* PERBAIKAN PAGINATION (SOLUSI UTAMA) */
    .pagination-container svg { width: 20px; } /* Mengecilkan icon panah bawaan laravel */
    .pagination-container nav div:first-child { display: none; } /* Sembunyikan info text "Showing..." yang berantakan */
    
    .pagination { display: flex !important; list-style: none; padding: 0; margin: 0; gap: 5px; }
    .page-item .page-link { 
        border-radius: 6px !important; 
        color: #5d5fef !important; 
        border: 1px solid #e2e8f0 !important;
        padding: 8px 14px;
        font-size: 13px;
        text-decoration: none;
    }
    .page-item.active .page-link { 
        background-color: #5d5fef !important; 
        border-color: #5d5fef !important; 
        color: white !important; 
    }
    .page-item.disabled .page-link { color: #cbd5e0 !important; background-color: #f8fafc; }

    /* Aksi Group */
    .action-group { display: flex; gap: 8px; }
    .btn-edit { background-color: #ffc107 !important; color: #000 !important; border: none; font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 4px; text-decoration: none; }
    .btn-hapus { background-color: #ff4d4d !important; color: #fff !important; border: none; font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 4px; }
</style>

<div class="container mt-5">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">✅ {{ session('success') }}</div>
    @endif

    <div class="card-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="title-master">Master Barang</h2>
            <div>
                <a href="{{ route('transaksi.index') }}" class="btn-kembali">← Kembali ke Kasir</a>
                <a href="{{ route('product.create') }}" class="btn-tambah">+ Tambah Barang</a>
            </div>
        </div>

        <form action="{{ route('product.index') }}" method="GET">
            <div class="search-wrapper">
                <input type="text" name="search" class="search-input" 
                       placeholder="Cari kode atau nama barang..." value="{{ request('search') }}">
                <button type="submit" class="btn-cari">Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th width="150">Kode</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th width="100">Stok</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr>
                        <td class="kode-text">{{ $p->kode_barang }}</td>
                        <td>{{ $p->nama_barang }}</td>
                        <td class="fw-bold">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $p->stok }}</span></td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('product.edit', $p->id) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('product.destroy', $p->id) }}" method="POST" class="m-0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-hapus" onclick="return confirm('Hapus data ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-5 text-muted">Data tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-container d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted small">
                Menampilkan <b>{{ $products->firstItem() ?? 0 }}</b> - <b>{{ $products->lastItem() ?? 0 }}</b> dari <b>{{ $products->total() }}</b> barang
            </div>
            <div>
                {{ $products->appends(['search' => request('search')])->links() }}
            </div>
        </div>
    </div>
</div>
@endsection