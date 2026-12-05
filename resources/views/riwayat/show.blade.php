@extends('layouts.app')
@section('title', 'Struk ' . $transaction->invoice . ' — Kasir & Stok Barang')
@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-md mx-auto">
<h1 class="text-xl font-bold text-center">Kasir &amp; Stok Barang</h1>
<p class="text-center text-sm text-slate-500 mb-4">Struk Belanja</p>
<p class="text-sm">Invoice: <b>{{ $transaction->invoice }}</b></p>
<p class="text-sm">Tanggal: {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
<p class="text-sm">Metode: <span class="capitalize">{{ $transaction->metode_bayar }}</span></p>
<hr class="my-3">
<table class="w-full text-sm"><tbody>
@foreach($transaction->items as $item)<tr class="border-b"><td class="py-2">{{ $item->product->nama ?? 'Produk dihapus' }}<br><span class="text-slate-500">Rp {{ number_format($item->harga, 0, ',', '.') }} x {{ $item->jumlah }}</span></td><td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>@endforeach
</tbody></table>
<p class="flex justify-between font-bold mt-3"><span>Total</span><span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span></p>
<p class="flex justify-between text-sm"><span>Bayar</span><span>Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</span></p>
<p class="flex justify-between text-sm"><span>Kembalian</span><span>Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</span></p>
<div class="text-center mt-4"><a href="{{ route('riwayat.index') }}" class="text-blue-600 text-sm">← Kembali ke Riwayat</a> &nbsp; <a href="{{ route('kasir.index') }}" class="text-blue-600 text-sm">Kasir Baru →</a></div>
</div>
@endsection
