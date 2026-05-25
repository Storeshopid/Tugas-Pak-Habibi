<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $products = Product::when($search, function ($query, $search) {
                $query->where('kode_barang', 'like', "%{$search}%")
                      ->orWhere('nama_barang', 'like', "%{$search}%");
            })
            ->paginate(5);

        return view('product.index', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:products',
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
        ]);

        Product::create($request->all());

        return redirect()->route('product.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    // 🔹 EDIT
    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    // 🔹 UPDATE
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'kode_barang' => 'required|unique:products,kode_barang,' . $product->id,
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
        ]);

        $product->update($request->all());

        return redirect()->route('product.index')
            ->with('success', 'Barang berhasil diupdate');
    }

    // 🔹 DELETE
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('product.index')
            ->with('success', 'Barang berhasil dihapus');
    }
}
