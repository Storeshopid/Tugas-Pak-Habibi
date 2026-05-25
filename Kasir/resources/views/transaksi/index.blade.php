@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .card-panel { background: white; border: 1px solid #dee2e6; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    
    /* Tombol Kelola Barang */
    .btn-kelola { 
        background: #212529; 
        color: white !important; 
        border: none; 
        font-size: 13px; 
        font-weight: 600;
        border-radius: 4px; 
        padding: 8px 20px; 
        text-decoration: none; 
        display: inline-block; 
        margin-bottom: 15px;
        transition: 0.2s;
    }
    .btn-kelola:hover { background-color: #000; opacity: 0.9; }
    
    .btn-biru-keranjang { background-color: #0d6efd !important; color: white !important; border: none; font-size: 13px; padding: 5px 12px; border-radius: 4px; font-weight: 600; }
    .btn-checkout { background-color: #198754 !important; color: white !important; width: 100%; border: none; padding: 12px; border-radius: 6px; font-weight: bold; font-size: 16px; }
    .btn-x { color: #dc3545; border: 1px solid #fecaca; background: #fff; padding: 0 6px; border-radius: 4px; cursor: pointer; font-weight: bold; text-decoration: none; }
    
    .qty-control { display: flex; align-items: center; justify-content: center; gap: 5px; }
    .qty-number { font-weight: bold; min-width: 25px; text-align: center; }
    
    /* Warna teks kembalian */
    .text-kurang { color: #dc3545 !important; } /* Merah jika kurang */
    .text-pas { color: #198754 !important; }    /* Hijau jika cukup/lebih */
</style>

<div class="container-fluid px-4 mt-4">
    <h4 class="fw-bold mb-4">Transaksi Baru</h4>

    <div class="row">
        <div class="col-md-8">
            <div class="d-block">
                <a href="{{ route('product.index') }}" class="btn-kelola">📦 Kelola Barang</a>
            </div>
            
            <div class="card-panel">
                <form action="{{ route('transaksi.index') }}" method="GET" class="input-group mb-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari kode / nama barang..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary text-dark" type="submit">Cari</button>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr class="text-secondary">
                                <th>Barang</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $p)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $p->nama_barang }}</span><br>
                                    <small class="text-muted">{{ $p->kode_barang }}</small>
                                </td>
                                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $p->stok }}</span></td>
                                <td class="text-end">
                                    <button class="btn-biru-keranjang btn-add-cart" 
                                        data-id="{{ $p->id }}" 
                                        data-nama="{{ $p->nama_barang }}" 
                                        data-kode="{{ $p->kode_barang }}" 
                                        data-harga="{{ $p->harga }}"
                                        data-stok="{{ $p->stok }}">
                                        + Pilih
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Barang tidak ditemukan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <span class="fw-bold fs-5 mb-2 d-block">Keranjang Belanja</span>
            
            <form action="{{ route('transaksi.store') }}" method="POST" id="formTransaksi" class="card-panel">
                @csrf
                <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                    <table class="table table-borderless">
                        <tbody id="cart-content">
                            </tbody>
                    </table>
                </div>

                <hr>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold text-muted">Total</span>
                    <span class="fs-4 fw-bold text-dark" id="total-text">Rp 0</span>
                    <input type="hidden" name="total_harga" id="total-input" value="0">
                </div>

                <div class="mb-3">
                    <label class="text-muted small fw-bold">Uang Bayar</label>
                    <input type="number" name="uang_bayar" id="bayar-input" class="form-control form-control-lg border-primary" placeholder="0" required>
                </div>
                <div class="mb-4">
                    <label class="text-muted small fw-bold">Kembalian</label>
                    <h5 class="fw-bold text-pas" id="kembalian-text">Rp 0</h5>
                </div>

                <button type="submit" class="btn-checkout">CHECKOUT</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let keranjang = {};

    function formatRupiah(angka) {
        return "Rp " + new Intl.NumberFormat('id-ID').format(angka);
    }

    // 1. TAMBAH KE KERANJANG
    $('.btn-add-cart').on('click', function() {
        let id = $(this).data('id');
        let nama = $(this).data('nama');
        let harga = parseInt($(this).data('harga'));
        let stok = parseInt($(this).data('stok'));

        if (stok < 1) return alert('Stok Habis!');

        if (keranjang[id]) {
            if (keranjang[id].qty < stok) keranjang[id].qty++;
            else alert('Stok maksimal!');
        } else {
            keranjang[id] = { id, nama, harga, stok, qty: 1 };
        }
        renderKeranjang();
    });

    // 2. TOMBOL PLUS MINUS
    $(document).on('click', '.btn-qty', function() {
        let id = $(this).data('id');
        let tipe = $(this).data('type');

        if (tipe === 'plus') {
            if (keranjang[id].qty < keranjang[id].stok) keranjang[id].qty++;
            else alert('Stok maksimal!');
        } else {
            if (keranjang[id].qty > 1) keranjang[id].qty--;
            else delete keranjang[id];
        }
        renderKeranjang();
    });

    // 3. HAPUS ITEM
    $(document).on('click', '.btn-hapus', function() {
        delete keranjang[$(this).data('id')];
        renderKeranjang();
    });

    function renderKeranjang() {
        let html = '';
        let total = 0;

        Object.values(keranjang).forEach(item => {
            let subtotal = item.harga * item.qty;
            total += subtotal;
            html += `
                <tr class="border-bottom">
                    <td>
                        <input type="hidden" name="items[${item.id}][product_id]" value="${item.id}">
                        <input type="hidden" name="items[${item.id}][qty]" value="${item.qty}">
                        <div class="fw-bold" style="font-size: 13px;">${item.nama}</div>
                        <div class="small text-muted">${formatRupiah(item.harga)}</div>
                    </td>
                    <td>
                        <div class="qty-control">
                            <button type="button" class="btn btn-sm btn-outline-secondary btn-qty" data-id="${item.id}" data-type="minus">-</button>
                            <span class="qty-number">${item.qty}</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary btn-qty" data-id="${item.id}" data-type="plus">+</button>
                        </div>
                    </td>
                    <td class="text-end fw-bold">${formatRupiah(subtotal)}</td>
                    <td class="text-end"><span class="btn-x btn-hapus" data-id="${item.id}">×</span></td>
                </tr>`;
        });

        $('#cart-content').html(html || '<tr><td colspan="4" class="text-center py-3 text-muted">Keranjang Kosong</td></tr>');
        $('#total-text').text(formatRupiah(total));
        $('#total-input').val(total);
        hitungKembalian();
    }

    // Hitung kembalian saat input uang bayar berubah
    $('#bayar-input').on('input', hitungKembalian);

    function hitungKembalian() {
        let total = parseInt($('#total-input').val()) || 0;
        let bayar = parseInt($('#bayar-input').val()) || 0;
        let sisa = bayar - total;

        if (sisa >= 0) {
            $('#kembalian-text').text(formatRupiah(sisa)).removeClass('text-kurang').addClass('text-pas');
        } else {
            $('#kembalian-text').text("Kurang " + formatRupiah(Math.abs(sisa))).removeClass('text-pas').addClass('text-kurang');
        }
    }

    // 4. VALIDASI CHECKOUT DENGAN ALERT KEMBALIAN
    $('#formTransaksi').on('submit', function(e) {
        let total = parseInt($('#total-input').val());
        let bayar = parseInt($('#bayar-input').val());
        let sisa = bayar - total;

        if (total === 0) {
            e.preventDefault();
            alert('Pilih barang dulu bos!');
            return;
        }

        if (bayar < total) {
            e.preventDefault();
            alert('bayaran kurang! Kurang: ' + formatRupiah(total - bayar));
        } else {
            if (sisa > 0) {
                alert('barang telah di bayar. Kembalian anda: ' + formatRupiah(sisa));
            } else {
                alert('barang telah di bayar. Uang pas.');
            }
        }
    });
});
</script>
@endsection