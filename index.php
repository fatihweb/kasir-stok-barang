<?php
$pageTitle = 'Beranda';
$active = 'beranda';
require_once __DIR__ . '/includes/header.php';

$pdo = getPDO();

/* Penjualan hari ini */
$penjualanHariIni = $pdo->query(
    "SELECT COALESCE(SUM(total), 0) AS total, COUNT(*) AS jumlah
     FROM transactions WHERE DATE(created_at) = CURDATE()"
)->fetch();

/* Nilai stok dihitung dari harga modal x stok */
$nilaiStok = $pdo->query(
    "SELECT COALESCE(SUM(cost * stock), 0) AS nilai, COALESCE(SUM(stock), 0) AS unit
     FROM products"
)->fetch();

/* Produk menipis: stok <= stok minimum */
$stmt = $pdo->query(
    "SELECT * FROM products WHERE stock <= min_stock ORDER BY stock ASC"
);
$menipis = $stmt->fetchAll();

/* 5 transaksi terakhir */
$terakhir = $pdo->query(
    "SELECT * FROM transactions ORDER BY created_at DESC LIMIT 5"
)->fetchAll();
?>
<h1>Beranda</h1>
<p class="sub">Ringkasan toko hari ini — <?= e(date('d F Y')) ?></p>

<div class="grid-stat">
    <div class="stat hijau">
        <div class="label">Penjualan Hari Ini</div>
        <div class="nilai"><?= rupiah($penjualanHariIni['total']) ?></div>
        <div class="ket"><?= (int) $penjualanHariIni['jumlah'] ?> transaksi</div>
    </div>
    <div class="stat">
        <div class="label">Nilai Stok</div>
        <div class="nilai"><?= rupiah($nilaiStok['nilai']) ?></div>
        <div class="ket"><?= (int) $nilaiStok['unit'] ?> unit barang</div>
    </div>
    <div class="stat <?= count($menipis) > 0 ? 'kuning' : '' ?>">
        <div class="label">Stok Menipis</div>
        <div class="nilai"><?= count($menipis) ?> produk</div>
        <div class="ket">stok di bawah batas minimum</div>
    </div>
    <div class="stat">
        <div class="label">Total Produk</div>
        <div class="nilai"><?= (int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn() ?></div>
        <div class="ket"><a href="produk.php">Kelola produk &rarr;</a></div>
    </div>
</div>

<?php if ($menipis): ?>
<div class="card">
    <h2>⚠️ Peringatan Stok Menipis</h2>
    <table>
        <tr><th>Produk</th><th>SKU</th><th class="kanan">Stok</th><th class="kanan">Min.</th><th></th></tr>
        <?php foreach ($menipis as $p): ?>
        <tr>
            <td><strong><?= e($p['name']) ?></strong></td>
            <td><?= e($p['sku']) ?></td>
            <td class="kanan"><span class="badge badge-merah"><?= (int) $p['stock'] ?> <?= e($p['unit']) ?></span></td>
            <td class="kanan"><?= (int) $p['min_stock'] ?></td>
            <td><a href="produk.php?edit=<?= (int) $p['id'] ?>#stok">Tambah stok</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php endif; ?>

<div class="card">
    <h2>Transaksi Terakhir</h2>
    <?php if (!$terakhir): ?>
        <p class="keranjang-kosong">Belum ada transaksi. Mulai jualan dari menu <a href="kasir.php">Kasir</a>.</p>
    <?php else: ?>
    <table>
        <tr><th>Invoice</th><th>Waktu</th><th>Bayar</th><th class="kanan">Total</th><th></th></tr>
        <?php foreach ($terakhir as $t): ?>
        <tr>
            <td><strong><?= e($t['invoice']) ?></strong></td>
            <td><?= e(date('d/m/Y H:i', strtotime($t['created_at']))) ?></td>
            <td><span class="badge badge-biru"><?= e($t['payment_method']) ?></span></td>
            <td class="kanan"><strong><?= rupiah($t['total']) ?></strong></td>
            <td><a href="riwayat.php?id=<?= (int) $t['id'] ?>">Lihat struk</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
