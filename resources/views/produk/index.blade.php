@extends('layouts.app')
@section('title', 'Produk — Kasir & Stok Barang')
@section('content')
<div class="flex justify-between items-center mb-4"><h1 class="text-2xl font-bold">Produk &amp; Stok</h1><a href="{{ route('produk.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Produk</a></div>
<form method="GET" action="{{ route('produk.index') }}" class="mb-4 flex gap-2">
<input type="text" name="q" value="{{ $q }}" placeholder="Cari nama / SKU / kategori..." class="flex-1 border rounded px-3 py-2">
<button class="bg-slate-900 text-white px-4 py-2 rounded">Cari</button>
</form>
<div class="bg-white rounded-lg shadow overflow-x-auto">
<table class="w-full text-sm"><thead><tr class="text-left border-b bg-slate-50"><th class="p-3">Produk</th><th>SKU</th><th>Harga Jual</th><th>Modal</th><th>Stok</th><th>Atur Stok</th><th></th></tr></thead><tbody>
@foreach($products as $p)
<tr class="border-b align-top">
<td class="p-3"><p class="font-bold">{{ $p->nama }}</p><p class="text-slate-500 text-xs">{{ $p->kategori }} • {{ $p->satuan }}</p></td>
<td>{{ $p->sku }}</td>
<td>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
<td>Rp {{ number_format($p->harga_modal, 0, ',', '.') }}</td>
<td><span class="{{ $p->stok_menipis ? 'text-red-600 font-bold' : '' }}">{{ $p->stok }}</span>@if($p->stok_menipis)<span class="block text-xs text-red-600">Menipis!</span>@endif</td>
<td>
<form method="POST" action="{{ route('produk.stok', $p) }}" class="flex flex-wrap gap-1">
@csrf
<select name="tipe" class="border rounded px-1 py-1 text-xs"><option value="masuk">Masuk</option><option value="keluar">Keluar</option><option value="setel">Setel</option></select>
<input type="number" name="jumlah" min="0" value="0" class="border rounded px-1 py-1 w-16 text-xs">
<input type="text" name="catatan" placeholder="Catatan" class="border rounded px-1 py-1 w-24 text-xs">
<button class="bg-slate-900 text-white px-2 py-1 rounded text-xs">Simpan</button>
</form>
</td>
<td class="p-3 whitespace-nowrap"><a class="text-blue-600 mr-2" href="{{ route('produk.edit', $p) }}">Edit</a>
<form method="POST" action="{{ route('produk.destroy', $p) }}" class="inline" onsubmit="return confirm('Hapus produk {{ $p->nama }}?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form></td>
</tr>
@endforeach
</tbody></table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
