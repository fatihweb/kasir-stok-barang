@extends('layouts.app')
@section('title', 'Riwayat — Kasir & Stok Barang')
@section('content')
<h1 class="text-2xl font-bold mb-4">Riwayat</h1>
<div class="bg-white rounded-lg shadow p-4 mb-6">
<h2 class="font-bold mb-3">Penjualan</h2>
@if($transactions->isEmpty())<p class="text-slate-500 text-sm">Belum ada transaksi.</p>
@else
<table class="w-full text-sm"><thead><tr class="text-left border-b"><th class="py-2">Invoice</th><th>Tanggal</th><th>Metode</th><th>Bayar</th><th>Kembalian</th><th class="text-right">Total</th><th></th></tr></thead><tbody>
@foreach($transactions as $t)<tr class="border-b"><td class="py-2">{{ $t->invoice }}</td><td>{{ $t->created_at->format('d/m/Y H:i') }}</td><td class="capitalize">{{ $t->metode_bayar }}</td><td>Rp {{ number_format($t->bayar, 0, ',', '.') }}</td><td>Rp {{ number_format($t->kembalian, 0, ',', '.') }}</td><td class="text-right">Rp {{ number_format($t->total, 0, ',', '.') }}</td><td class="text-right"><a class="text-blue-600" href="{{ route('riwayat.show', $t) }}">Struk</a></td></tr>@endforeach
</tbody></table>
<div class="mt-4">{{ $transactions->links() }}</div>
@endif
</div>
<div class="bg-white rounded-lg shadow p-4">
<h2 class="font-bold mb-3">Log Pergerakan Stok (30 terakhir)</h2>
@if($movements->isEmpty())<p class="text-slate-500 text-sm">Belum ada pergerakan stok.</p>
@else
<table class="w-full text-sm"><thead><tr class="text-left border-b"><th class="py-2">Waktu</th><th>Produk</th><th>Tipe</th><th>Jumlah</th><th>Stok</th><th>Catatan</th></tr></thead><tbody>
@foreach($movements as $m)<tr class="border-b"><td class="py-2">{{ $m->created_at->format('d/m/Y H:i') }}</td><td>{{ $m->product->nama ?? '-' }}</td><td class="capitalize">{{ $m->tipe }}</td><td>{{ $m->jumlah > 0 ? '+' : '' }}{{ $m->jumlah }}</td><td>{{ $m->stok_sebelum }} → {{ $m->stok_sesudah }}</td><td>{{ $m->catatan }}</td></tr>@endforeach
</tbody></table>
@endif
</div>
@endsection
