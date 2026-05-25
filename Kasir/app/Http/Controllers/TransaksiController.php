<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller {
    public function index(Request $request) {
        $search = $request->search;
        $products = Product::when($search, function($q, $search) {
            $q->where('nama_barang', 'like', "%$search%")
              ->orWhere('kode_barang', 'like', "%$search%");
        })->where('stok', '>', 0)->get();

        return view('transaksi.index', compact('products'));
    }

    public function store(Request $request) {
        $request->validate([
            'total_harga' => 'required|numeric',
            'uang_bayar' => 'required|numeric|min:' . $request->total_harga,
            'items' => 'required|array',
        ]);

        try {
            DB::beginTransaction();

            // 1. Simpan Header Transaksi
            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX-' . strtoupper(uniqid()),
                'total_harga' => $request->total_harga,
                'uang_bayar' => $request->uang_bayar,
                'kembalian' => $request->uang_bayar - $request->total_harga,
                'kasir' => 'Admin'
            ]);

            // 2. Simpan Detail dan Potong Stok
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Cek stok sekali lagi di server
                if ($product->stok < $item['qty']) {
                    throw new \Exception("Stok {$product->nama_barang} tidak mencukupi!");
                }

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'harga_satuan' => $product->harga,
                    'subtotal' => $product->harga * $item['qty'],
                ]);

                // POTONG STOK OTOMATIS
                $product->decrement('stok', $item['qty']);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Transaksi Berhasil Disimpan!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}