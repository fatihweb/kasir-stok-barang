<?php
require_once __DIR__ . '/functions.php';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Kasir & Stok Barang') ?> — Kasir Toko</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">🛒 Kasir<span>Toko</span></a>
        <nav class="nav">
            <a href="index.php" class="<?= ($active ?? '') === 'beranda' ? 'aktif' : '' ?>">Beranda</a>
            <a href="kasir.php" class="<?= ($active ?? '') === 'kasir' ? 'aktif' : '' ?>">Kasir</a>
            <a href="produk.php" class="<?= ($active ?? '') === 'produk' ? 'aktif' : '' ?>">Produk</a>
            <a href="riwayat.php" class="<?= ($active ?? '') === 'riwayat' ? 'aktif' : '' ?>">Riwayat</a>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div>
<?php endif; ?>
