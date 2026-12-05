@extends('layouts.app')
@section('title', 'Kasir — Kasir & Stok Barang')
@section('content')
<h1 class="text-2xl font-bold mb-4">Kasir</h1>
<form method="GET" action="{{ route('kasir.index') }}" class="mb-4 flex gap-2">
<input type="text" name="q" value="{{ $q }}" placeholder="Cari produk / SKU..." class="flex-1 border rounded px-3 py-2">
<button class="bg-slate-900 text-white px-4 py-2 rounded">Cari</button>
</form>
<div class="grid grid-cols-1 lg:grid-cols-5 gap-4">
<div class="lg:col-span-3 grid grid-cols-2 sm:grid-cols-3 gap-3 content-start">
@foreach($products as $p)
<button type="button" onclick="tambah({{ $p->id }}, '{{ addslashes($p->nama) }}', {{ $p->harga_jual }}, {{ $p->stok }})" class="bg-white rounded-lg shadow p-3 text-left hover:ring-2 hover:ring-blue-500">
<p class="font-bold text-sm">{{ $p->nama }}</p>
<p class="text-xs text-slate-500">{{ $p->sku }} • Stok {{ $p->stok }}</p>
<p class="font-bold text-blue-700 mt-1">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</p>
</button>
@endforeach
@if($products->isEmpty())<p class="text-slate-500 col-span-full">Tidak ada produk dengan stok tersedia.</p>@endif
</div>
<div class="lg:col-span-2 bg-white rounded-lg shadow p-4 h-fit">
<h2 class="font-bold mb-3">Keranjang</h2>
<form method="POST" action="{{ route('kasir.checkout') }}" id="formCheckout">
@csrf
<div id="keranjang"></div>
<p class="flex justify-between font-bold text-lg mt-3"><span>Total</span><span id="totalText">Rp 0</span></p>
<label class="block text-sm mt-4 mb-1">Metode Bayar</label>
<select name="metode_bayar" id="metode" class="w-full border rounded px-3 py-2" onchange="hitung()">
<option value="tunai">Tunai</option><option value="qris">QRIS</option><option value="transfer">Transfer</option><option value="kartu">Kartu</option>
</select>
<label class="block text-sm mt-3 mb-1">Uang Bayar (Tunai)</label>
<input type="number" name="bayar" id="bayar" value="0" min="0" oninput="hitung()" class="w-full border rounded px-3 py-2">
<p class="flex justify-between mt-2"><span>Kembalian</span><span id="kembalianText" class="font-bold">Rp 0</span></p>
<button type="submit" class="w-full bg-green-600 text-white py-2 rounded mt-4 font-bold">Bayar Sekarang</button>
</form>
</div>
</div>
@push('scripts')
<script>
let cart = {};
function rupiah(n){ return 'Rp ' + n.toLocaleString('id-ID'); }
function tambah(id, nama, harga, stok){
  if(cart[id]){ if(cart[id].jumlah >= stok){ alert('Stok ' + nama + ' tidak cukup.'); return; } cart[id].jumlah++; }
  else { cart[id] = {id, nama, harga, jumlah: 1, stok}; }
  render();
}
function ubah(id, delta){
  if(!cart[id]) return;
  cart[id].jumlah += delta;
  if(cart[id].jumlah <= 0) delete cart[id];
  if(cart[id] && cart[id].jumlah > cart[id].stok) cart[id].jumlah = cart[id].stok;
  render();
}
function render(){
  let total = 0, html = '';
  Object.values(cart).forEach(item => {
    let sub = item.harga * item.jumlah; total += sub;
    html += '<div class="flex justify-between items-center border-b py-2 text-sm"><div><p class="font-bold">'+item.nama+'</p><p class="text-slate-500">'+rupiah(item.harga)+' x '+item.jumlah+' = '+rupiah(sub)+'</p></div><div class="flex gap-1"><button type="button" onclick="ubah('+item.id+',-1)" class="border rounded px-2">-</button><button type="button" onclick="ubah('+item.id+',1)" class="border rounded px-2">+</button></div></div>';
    html += '<input type="hidden" name="items['+item.id+'][product_id]" value="'+item.id+'"><input type="hidden" name="items['+item.id+'][jumlah]" value="'+item.jumlah+'">';
  });
  if(!Object.keys(cart).length) html = '<p class="text-slate-500 text-sm">Keranjang masih kosong. Ketuk produk di kiri.</p>';
  document.getElementById('keranjang').innerHTML = html;
  document.getElementById('totalText').textContent = rupiah(total);
  document.getElementById('formCheckout').dataset.total = total;
  hitung();
}
function hitung(){
  let total = parseInt(document.getElementById('formCheckout').dataset.total || '0');
  let metode = document.getElementById('metode').value;
  let bayar = parseInt(document.getElementById('bayar').value || '0');
  let kembali = metode === 'tunai' ? Math.max(0, bayar - total) : 0;
  document.getElementById('kembalianText').textContent = rupiah(kembali);
}
document.getElementById('formCheckout').addEventListener('submit', function(e){
  let total = parseInt(this.dataset.total || '0');
  let metode = document.getElementById('metode').value;
  let bayar = parseInt(document.getElementById('bayar').value || '0');
  if(metode === 'tunai' && bayar < total){
    e.preventDefault();
    alert('Uang bayar kurang dari total belanja. Total: ' + rupiah(total));
  }
});
render();
</script>
@endpush
@endsection
