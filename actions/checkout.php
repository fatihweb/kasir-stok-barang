<?php
/**
 * Proses checkout kasir — dipanggil kasir.php via fetch (JSON).
 * Mengurangi stok dan mencatat transaksi dalam satu DB transaction,
 * jadi tidak ada transaksi setengah jadi kalau ada yang gagal.
 */
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input) || empty($input['items']) || !is_array($input['items'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Keranjang kosong.']);
    exit;
}

$metode = $input['payment_method'] ?? 'Tunai';
$metodeValid = ['Tunai', 'QRIS', 'Transfer', 'Kartu'];
if (!in_array($metode, $metodeValid, true)) {
    $metode = 'Tunai';
}
$bayar = max(0, (float) ($input['amount_paid'] ?? 0));

$pdo = getPDO();

try {
    $pdo->beginTransaction();

    $total = 0;
    $baris = [];
    $stmtProduk = $pdo->prepare("SELECT * FROM products WHERE id = :id FOR UPDATE");
    foreach ($input['items'] as $item) {
        $id  = (int) ($item['id'] ?? 0);
        $qty = (int) ($item['qty'] ?? 0);
        if ($id <= 0 || $qty <= 0) {
            throw new Exception('Item keranjang tidak valid.');
        }
        $stmtProduk->execute(['id' => $id]);
        $produk = $stmtProduk->fetch();
        if (!$produk) {
            throw new Exception('Produk tidak ditemukan.');
        }
        if ((int) $produk['stock'] < $qty) {
            throw new Exception('Stok ' . $produk['name'] . ' tidak mencukupi (tersisa ' . $produk['stock'] . ').');
        }
        $subtotal = (float) $produk['price'] * $qty;
        $total += $subtotal;
        $baris[] = ['produk' => $produk, 'qty' => $qty, 'subtotal' => $subtotal];
    }

    if ($total <= 0) {
        throw new Exception('Total transaksi tidak valid.');
    }
    if ($metode === 'Tunai' && $bayar < $total) {
        throw new Exception('Uang bayar kurang dari total.');
    }
    if ($metode !== 'Tunai') {
        $bayar = $total; // non-tunai: bayar pas, tanpa kembalian
    }
    $kembalian = $bayar - $total;

    $invoice = buatInvoice($pdo);
    $stmt = $pdo->prepare(
        "INSERT INTO transactions (invoice, total, payment_method, amount_paid, change_amount)
         VALUES (:invoice, :total, :metode, :bayar, :kembali)"
    );
    $stmt->execute([
        'invoice' => $invoice, 'total' => $total, 'metode' => $metode,
        'bayar' => $bayar, 'kembali' => $kembalian,
    ]);
    $transactionId = (int) $pdo->lastInsertId();

    $stmtItem = $pdo->prepare(
        "INSERT INTO transaction_items (transaction_id, product_id, product_name, price, qty, subtotal)
         VALUES (:trx, :pid, :nama, :harga, :qty, :subtotal)"
    );
    $stmtStok = $pdo->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id");
    $stmtLog = $pdo->prepare(
        "INSERT INTO stock_movements (product_id, type, qty, stock_before, stock_after, note, reference)
         VALUES (:pid, 'penjualan', :qty, :sebelum, :sesudah, 'Penjualan', :ref)"
    );

    $ringkasan = [];
    foreach ($baris as $b) {
        $p = $b['produk'];
        $stmtItem->execute([
            'trx' => $transactionId, 'pid' => $p['id'], 'nama' => $p['name'],
            'harga' => $p['price'], 'qty' => $b['qty'], 'subtotal' => $b['subtotal'],
        ]);
        $stmtStok->execute(['qty' => $b['qty'], 'id' => $p['id']]);
        $stmtLog->execute([
            'pid' => $p['id'], 'qty' => -$b['qty'],
            'sebelum' => $p['stock'], 'sesudah' => (int) $p['stock'] - $b['qty'],
            'ref' => $invoice,
        ]);
        $ringkasan[] = ['nama' => $p['name'], 'qty' => $b['qty'], 'subtotal' => $b['subtotal']];
    }

    $pdo->commit();
    echo json_encode([
        'ok' => true,
        'invoice' => $invoice,
        'total' => $total,
        'amount_paid' => $bayar,
        'change_amount' => $kembalian,
        'created_at' => date('d/m/Y H:i'),
        'items' => $ringkasan,
    ]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
