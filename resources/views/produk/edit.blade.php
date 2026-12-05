@extends('layouts.app')
@section('title', 'Edit Produk — Kasir & Stok Barang')
@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Produk: {{ $product->nama }}</h1>
<form method="POST" action="{{ route('produk.update', $product) }}" class="bg-white rounded-lg shadow p-4 max-w-lg space-y-3">
@csrf @method('PUT')
<label class="block text-sm">Nama Produk<input type="text" name="nama" required value="{{ old('nama', $product->nama) }}" class="w-full border rounded px-3 py-2 mt-1"></label>
<label class="block text-sm">SKU<input type="text" name="sku" required value="{{ old('sku', $product->sku) }}" class="w-full border rounded px-3 py-2 mt-1"></label>
<label class="block text-sm">Kategori<input type="text" name="kategori" value="{{ old('kategori', $product->kategori) }}" class="w-full border rounded px-3 py-2 mt-1"></label>
<label class="block text-sm">Satuan<input type="text" name="satuan" required value="{{ old('satuan', $product->satuan) }}" class="w-full border rounded px-3 py-2 mt-1"></label>
<div class="grid grid-cols-2 gap-3">
<label class="block text-sm">Harga Jual (Rp)<input type="number" name="harga_jual" required min="0" value="{{ old('harga_jual', $product->harga_jual) }}" class="w-full border rounded px-3 py-2 mt-1"></label>
<label class="block text-sm">Harga Modal (Rp)<input type="number" name="harga_modal" required min="0" value="{{ old('harga_modal', $product->harga_modal) }}" class="w-full border rounded px-3 py-2 mt-1"></label>
<label class="block text-sm">Stok Minimum<input type="number" name="stok_minimum" required min="0" value="{{ old('stok_minimum', $product->stok_minimum) }}" class="w-full border rounded px-3 py-2 mt-1"></label>
</div>
<p class="text-sm text-slate-500">Stok saat ini {{ $product->stok }} {{ $product->satuan }} — ubah stok lewat halaman Produk (Atur Stok), bukan di sini.</p>
<div class="flex gap-2"><button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Perubahan</button><a href="{{ route('produk.index') }}" class="px-4 py-2 border rounded">Batal</a></div>
</form>
@endsection
