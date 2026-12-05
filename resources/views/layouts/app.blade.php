<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Kasir & Stok Barang')</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>body{font-family:ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,sans-serif}</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
<header class="bg-slate-900 text-white">
<div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center gap-4 justify-between">
<a href="{{ route('dashboard') }}" class="text-lg font-bold">Kasir &amp; Stok Barang</a>
<nav class="flex flex-wrap gap-1 text-sm">
<a href="{{ route('dashboard') }}" class="px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('dashboard') ? 'bg-slate-700' : '' }}">Beranda</a>
<a href="{{ route('kasir.index') }}" class="px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('kasir.*') ? 'bg-slate-700' : '' }}">Kasir</a>
<a href="{{ route('produk.index') }}" class="px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('produk.*') ? 'bg-slate-700' : '' }}">Produk</a>
<a href="{{ route('riwayat.index') }}" class="px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('riwayat.*') ? 'bg-slate-700' : '' }}">Riwayat</a>
</nav>
</div>
</header>
<main class="max-w-6xl mx-auto px-4 py-6">
@if(session('success'))
<div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded">
<ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif
@yield('content')
</main>
<footer class="max-w-6xl mx-auto px-4 pb-6 text-center text-xs text-slate-500">Kasir &amp; Stok Barang — Laravel 11 + MySQL (Laragon)</footer>
@stack('scripts')
</body>
</html>
