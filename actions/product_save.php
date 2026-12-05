<?php
/** Simpan produk baru atau perubahan produk (dari produk.php). */
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../produk.php');
}

$pdo = getPDO();
$id       = (int) ($_POST['id'] ?? 0);
$nama     = trim($_POST['name'] ?? '');
$sku      = trim($_POST['sku'] ?? '');
$kategori = trim($_POST['category'] ?? 'Sembako');
$satuan   = trim($_POST['unit'] ?? 'pcs');
$harga    = max(0, (float) ($_POST['price'] ?? 0));
$modal    = max(0, (float) ($_POST['cost'] ?? 0));
$stok     = max(0, (int) ($_POST['stock'] ?? 0));
$minStok  = max(0, (int) ($_POST['min_stock'] ?? 5));

if ($nama === '' || $sku === '') {
    setFlash('error', 'Nama produk dan SKU wajib diisi.');
    redirect('../produk.php');
}

try {
    if ($id > 0) {
        $stmt = $pdo->prepare(
            "UPDATE products SET name = :nama, sku = :sku, category = :kategori, unit = :satuan,
             price = :harga, cost = :modal, stock = :stok, min_stock = :min
             WHERE id = :id"
        );
        $stmt->execute([
            'nama' => $nama, 'sku' => $sku, 'kategori' => $kategori, 'satuan' => $satuan,
            'harga' => $harga, 'modal' => $modal, 'stok' => $stok, 'min' => $minStok, 'id' => $id,
        ]);
        setFlash('sukses', 'Produk "' . $nama . '" berhasil diperbarui.');
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO products (sku, name, category, unit, price, cost, stock, min_stock)
             VALUES (:sku, :nama, :kategori, :satuan, :harga, :modal, :stok, :min)"
        );
        $stmt->execute([
            'sku' => $sku, 'nama' => $nama, 'kategori' => $kategori, 'satuan' => $satuan,
            'harga' => $harga, 'modal' => $modal, 'stok' => $stok, 'min' => $minStok,
        ]);
        setFlash('sukses', 'Produk "' . $nama . '" berhasil ditambahkan.');
    }
} catch (PDOException $e) {
    // 23000 = duplikat (biasanya SKU sudah dipakai produk lain)
    if ($e->getCode() === '23000') {
        setFlash('error', 'SKU "' . $sku . '" sudah dipakai produk lain.');
    } else {
        setFlash('error', 'Gagal menyimpan produk: ' . $e->getMessage());
    }
}

redirect('../produk.php');
