<?php
/** Atur stok: masuk / keluar / setel (opname). Mencatat ke stock_movements. */
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../produk.php');
}

$pdo = getPDO();
$productId = (int) ($_POST['product_id'] ?? 0);
$type      = $_POST['type'] ?? 'masuk';
$qty       = max(0, (int) ($_POST['qty'] ?? 0));
$note      = trim($_POST['note'] ?? '');

if (!in_array($type, ['masuk', 'keluar', 'penyesuaian'], true)) {
    $type = 'masuk';
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute(['id' => $productId]);
$produk = $stmt->fetch();
if (!$produk) {
    setFlash('error', 'Produk tidak ditemukan.');
    redirect('../produk.php');
}

$stokLama = (int) $produk['stock'];
if ($type === 'masuk') {
    $stokBaru = $stokLama + $qty;
    $perubahan = $qty;
} elseif ($type === 'keluar') {
    if ($qty > $stokLama) {
        setFlash('error', 'Stok keluar melebihi stok yang ada (' . $stokLama . ').');
        redirect('../produk.php?edit=' . $productId . '#stok');
    }
    $stokBaru = $stokLama - $qty;
    $perubahan = -$qty;
} else { // penyesuaian: qty = stok akhir yang benar
    $stokBaru = $qty;
    $perubahan = $qty - $stokLama;
}

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("UPDATE products SET stock = :stok WHERE id = :id");
    $stmt->execute(['stok' => $stokBaru, 'id' => $productId]);

    $stmt = $pdo->prepare(
        "INSERT INTO stock_movements (product_id, type, qty, stock_before, stock_after, note)
         VALUES (:pid, :type, :qty, :sebelum, :sesudah, :note)"
    );
    $stmt->execute([
        'pid' => $productId, 'type' => $type, 'qty' => $perubahan,
        'sebelum' => $stokLama, 'sesudah' => $stokBaru,
        'note' => $note !== '' ? $note : null,
    ]);
    $pdo->commit();
    setFlash('sukses', 'Stok "' . $produk['name'] . '" diubah: ' . $stokLama . ' → ' . $stokBaru . '.');
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    setFlash('error', 'Gagal mengubah stok: ' . $e->getMessage());
}

redirect('../produk.php?edit=' . $productId . '#stok');
