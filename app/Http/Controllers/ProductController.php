<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = (string) $request->query('q', '');
        $products = Product::when($q !== '', fn ($query) => $query->where('nama', 'like', '%'.$q.'%')->orWhere('sku', 'like', '%'.$q.'%')->orWhere('kategori', 'like', '%'.$q.'%'))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString();

        return view('produk.index', compact('products', 'q'));
    }

    public function create(): View
    {
        return view('produk.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:products,sku',
            'kategori' => 'nullable|string|max:100',
            'satuan' => 'required|string|max:20',
            'harga_jual' => 'required|integer|min:0',
            'harga_modal' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        $product = Product::create($data);

        if ($product->stok > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'tipe' => 'masuk',
                'jumlah' => $product->stok,
                'stok_sebelum' => 0,
                'stok_sesudah' => $product->stok,
                'catatan' => 'Stok awal produk baru',
            ]);
        }

        return redirect()->route('produk.index')->with('success', 'Produk '.$product->nama.' berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('produk.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:products,sku,'.$product->id,
            'kategori' => 'nullable|string|max:100',
            'satuan' => 'required|string|max:20',
            'harga_jual' => 'required|integer|min:0',
            'harga_modal' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        $product->update($data);

        return redirect()->route('produk.index')->with('success', 'Produk '.$product->nama.' berhasil diubah.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $nama = $product->nama;
        $product->delete();

        return redirect()->route('produk.index')->with('success', 'Produk '.$nama.' berhasil dihapus.');
    }

    public function adjustStock(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'tipe' => 'required|in:masuk,keluar,setel',
            'jumlah' => 'required|integer|min:0',
            'catatan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($data, $product) {
            $sebelum = $product->stok;
            $sesudah = match ($data['tipe']) {
                'masuk' => $sebelum + $data['jumlah'],
                'keluar' => max(0, $sebelum - $data['jumlah']),
                'setel' => $data['jumlah'],
            };
            $perubahan = $sesudah - $sebelum;

            $product->update(['stok' => $sesudah]);

            StockMovement::create([
                'product_id' => $product->id,
                'tipe' => $data['tipe'],
                'jumlah' => $perubahan,
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sesudah,
                'catatan' => $data['catatan'] ?? 'Penyesuaian stok ('.$data['tipe'].')',
            ]);
        });

        return redirect()->route('produk.index')->with('success', 'Stok '.$product->nama.' berhasil disesuaikan.');
    }
}
