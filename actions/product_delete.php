<?php
/** Hapus produk. Riwayat transaksi tetap tersimpan karena
 *  transaction_items menyimpan nama produk (bukan hanya product_id). */
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../produk.php');
}

$pdo = getPDO();
$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT name FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);
$nama = $stmt->fetchColumn();

if (!$nama) {
    setFlash('error', 'Produk tidak ditemukan.');
    redirect('../produk.php');
}

$stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);

setFlash('sukses', 'Produk "' . $nama . '" berhasil dihapus.');
redirect('../produk.php');
