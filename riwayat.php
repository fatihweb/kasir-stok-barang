<?php
$pageTitle = 'Riwayat';
$active = 'riwayat';
require_once __DIR__ . '/includes/header.php';

$pdo = getPDO();
$tab = $_GET['tab'] ?? 'transaksi';

/* Detail satu transaksi (struk) */
if (!empty($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
    $stmt->execute(['id' => (int) $_GET['id']]);
    $trx = $stmt->fetch();
    if (!$trx) {
        setFlash('error', 'Transaksi tidak ditemukan.');
        redirect('riwayat.php');
    }
    $stmt = $pdo->prepare("SELECT * FROM transaction_items WHERE transaction_id = :id");
    $stmt->execute(['id' => $trx['id']]);
    $items = $stmt->fetchAll();
    ?>
    <h1>Struk — <?= e($trx['invoice']) ?></h1>
    <p class="sub"><?= e(date('d F Y, H:i', strtotime($trx['created_at']))) ?> &middot; <?= e($trx['payment_method']) ?></p>
    <div class="card struk">
        <?php foreach ($items as $it): ?>
            <?= e($it['product_name']) ?> x<?= (int) $it['qty'] ?> — <?= rupiah($it['subtotal']) ?><br>
        <?php endforeach; ?>
        <hr>
        Total: <?= rupiah($trx['total']) ?><br>
        Bayar: <?= rupiah($trx['amount_paid']) ?><br>
        Kembalian: <?= rupiah($trx['change_amount']) ?>
    </div>
    <p><a class="btn btn-abu" href="riwayat.php">&larr; Kembali ke Riwayat</a></p>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
?>
<h1>Riwayat</h1>
<p class="sub">Daftar penjualan dan log pergerakan stok.</p>

<div class="tabs">
    <a href="riwayat.php?tab=transaksi" class="<?= $tab === 'transaksi' ? 'aktif' : '' ?>">Transaksi</a>
    <a href="riwayat.php?tab=stok" class="<?= $tab === 'stok' ? 'aktif' : '' ?>">Pergerakan Stok</a>
</div>

<?php if ($tab === 'stok'): ?>
    <?php
    $log = $pdo->query(
        "SELECT sm.*, p.name AS product_name, p.unit
         FROM stock_movements sm
         JOIN products p ON p.id = sm.product_id
         ORDER BY sm.created_at DESC LIMIT 100"
    )->fetchAll();
    ?>
    <div class="card">
        <?php if (!$log): ?>
            <p class="keranjang-kosong">Belum ada pergerakan stok.</p>
        <?php else: ?>
        <table>
            <tr><th>Waktu</th><th>Produk</th><th>Jenis</th><th class="kanan">Perubahan</th><th class="kanan">Stok Akhir</th><th>Catatan</th></tr>
            <?php foreach ($log as $row): ?>
            <tr>
                <td><?= e(date('d/m/Y H:i', strtotime($row['created_at']))) ?></td>
                <td><strong><?= e($row['product_name']) ?></strong></td>
                <td>
                    <?php
                    $badge = ['masuk' => 'badge-hijau', 'keluar' => 'badge-merah', 'penjualan' => 'badge-biru', 'penyesuaian' => 'badge-kuning'][$row['type']] ?? 'badge-abu';
                    ?>
                    <span class="badge <?= $badge ?>"><?= e($row['type']) ?></span>
                </td>
                <td class="kanan"><?= ((int) $row['qty'] > 0 ? '+' : '') . (int) $row['qty'] ?> <?= e($row['unit']) ?></td>
                <td class="kanan"><?= (int) $row['stock_after'] ?></td>
                <td><?= e($row['note'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
<?php else: ?>
    <?php
    $tanggal = $_GET['tanggal'] ?? '';
    if ($tanggal !== '') {
        $stmt = $pdo->prepare("SELECT * FROM transactions WHERE DATE(created_at) = :tgl ORDER BY created_at DESC");
        $stmt->execute(['tgl' => $tanggal]);
    } else {
        $stmt = $pdo->query("SELECT * FROM transactions ORDER BY created_at DESC LIMIT 100");
    }
    $daftar = $stmt->fetchAll();
    $totalPeriode = array_sum(array_column($daftar, 'total'));
    ?>
    <div class="card">
        <form method="get" class="toolbar">
            <input type="hidden" name="tab" value="transaksi">
            <div>
                <label for="tanggal">Filter tanggal</label>
                <input type="date" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>">
            </div>
            <button class="btn btn-biru" type="submit">Filter</button>
            <?php if ($tanggal !== ''): ?><a class="btn btn-abu" href="riwayat.php">Reset</a><?php endif; ?>
        </form>
        <p>Total <?= count($daftar) ?> transaksi &middot; <strong><?= rupiah($totalPeriode) ?></strong></p>
        <?php if (!$daftar): ?>
            <p class="keranjang-kosong">Belum ada transaksi.</p>
        <?php else: ?>
        <table>
            <tr><th>Invoice</th><th>Waktu</th><th>Bayar</th><th class="kanan">Total</th><th class="kanan">Kembalian</th><th></th></tr>
            <?php foreach ($daftar as $t): ?>
            <tr>
                <td><strong><?= e($t['invoice']) ?></strong></td>
                <td><?= e(date('d/m/Y H:i', strtotime($t['created_at']))) ?></td>
                <td><span class="badge badge-biru"><?= e($t['payment_method']) ?></span></td>
                <td class="kanan"><strong><?= rupiah($t['total']) ?></strong></td>
                <td class="kanan"><?= rupiah($t['change_amount']) ?></td>
                <td><a href="riwayat.php?id=<?= (int) $t['id'] ?>">Struk</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
