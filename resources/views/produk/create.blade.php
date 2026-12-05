@extends('layouts.app')
@section('title', 'Tambah Produk — Kasir & Stok Barang')
@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Produk</h1>
<form method="POST" action="{{ route('produk.store') }}" class="bg-white rounded-lg shadow p-4 max-w-lg space-y-3">
@csrf
<label class="block text-sm">Nama Produk<input type="text" name="nama" required class="w-full border rounded px-3 py-2 mt-1"></label>
<label class="block text-sm">SKU<input type="text" name="sku" required class="w-full border rounded px-3 py-2 mt-1" placeholder="cth: BRS-002"></label>
<label class="block text-sm">Kategori<input type="text" name="kategori" class="w-full border rounded px-3 py-2 mt-1"></label>
<label class="block text-sm">Satuan<input type="text" name="satuan" required value="pcs" class="w-full border rounded px-3 py-2 mt-1"></label>
<div class="grid grid-cols-2 gap-3">
<label class="block text-sm">Harga Jual (Rp)<input type="number" name="harga_jual" required min="0" class="w-full border rounded px-3 py-2 mt-1"></label>
<label class="block text-sm">Harga Modal (Rp)<input type="number" name="harga_modal" required min="0" class="w-full border rounded px-3 py-2 mt-1"></label>
<label class="block text-sm">Stok Awal<input type="number" name="stok" required min="0" value="0" class="w-full border rounded px-3 py-2 mt-1"></label>
<label class="block text-sm">Stok Minimum<input type="number" name="stok_minimum" required min="0" value="0" class="w-full border rounded px-3 py-2 mt-1"></label>
</div>
<div class="flex gap-2"><button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button><a href="{{ route('produk.index') }}" class="px-4 py-2 border rounded">Batal</a></div>
</form>
@endsection
