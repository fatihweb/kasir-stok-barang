@extends('layouts.app')
@section('title', 'Beranda — Kasir & Stok Barang')
@section('content')
<h1 class="text-2xl font-bold mb-1">Beranda</h1>
<p class="text-slate-500 mb-6">Ringkasan toko hari ini, {{ now()->isoFormat('dddd, D MMMM Y') }}.</p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
<div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-slate-500">Penjualan Hari Ini</p><p class="text-2xl font-bold">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</p><p class="text-sm text-slate-500">{{ $jumlahTransaksiHariIni }} transaksi</p></div>
<div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-slate-500">Nilai Stok (Modal)</p><p class="text-2xl font-bold">Rp {{ number_format($nilaiStok, 0, ',', '.') }}</p></div>
<div class="bg-white rounded-lg shadow p-4"><p class="text-sm text-slate-500">Stok Menipis</p><p class="text-2xl font-bold {{ $stokMenipis->count() ? 'text-red-600' : '' }}">{{ $stokMenipis->count() }} produk</p></div>
</div>
@if($stokMenipis->count())
<div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
<h2 class="font-bold text-red-700 mb-2">Peringatan Stok Menipis</h2>
<ul class="list-disc list-inside text-sm">@foreach($stokMenipis as $p)<li>{{ $p->nama }} — tersisa {{ $p->stok }} {{ $p->satuan }} (minimum {{ $p->stok_minimum }})</li>@endforeach</ul>
</div>
@endif
<div class="bg-white rounded-lg shadow p-4">
<h2 class="font-bold mb-3">Transaksi Terakhir</h2>
@if($transaksiTerakhir->isEmpty())<p class="text-slate-500 text-sm">Belum ada transaksi hari ini.</p>
@else
<table class="w-full text-sm"><thead><tr class="text-left border-b"><th class="py-2">Invoice</th><th>Waktu</th><th>Metode</th><th class="text-right">Total</th><th></th></tr></thead><tbody>
@foreach($transaksiTerakhir as $t)<tr class="border-b"><td class="py-2">{{ $t->invoice }}</td><td>{{ $t->created_at->format('H:i') }}</td><td class="capitalize">{{ $t->metode_bayar }}</td><td class="text-right">Rp {{ number_format($t->total, 0, ',', '.') }}</td><td class="text-right"><a class="text-blue-600" href="{{ route('riwayat.show', $t) }}">Lihat</a></td></tr>@endforeach
</tbody></table>
@endif
</div>
@endsection
