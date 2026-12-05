<?php
$pageTitle = 'Produk';
$active = 'produk';
require_once __DIR__ . '/includes/header.php';

$pdo = getPDO();

/* Produk yang sedang diedit (kalau ada ?edit=id) */
$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => (int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

/* Daftar produk + pencarian */
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE :q OR sku LIKE :q OR category LIKE :q ORDER BY name ASC");
    $stmt->execute(['q' => '%' . $q . '%']);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY name ASC");
}
$produk = $stmt->fetchAll();
?>
<h1>Produk &amp; Stok</h1>
<p class="sub">Tambah, edit, hapus produk, dan atur stok masuk / keluar.</p>

<div class="card" id="form-produk">
    <h2 style="margin-top:0"><?= $edit ? 'Edit Produk: ' . e($edit['name']) : 'Tambah Produk Baru' ?></h2>
    <form method="post" action="actions/product_save.php">
        <input type="hidden" name="id" value="<?= $edit ? (int) $edit['id'] : '' ?>">
        <div class="form-grid">
            <div>
                <label for="name">Nama Produk *</label>
                <input type="text" id="name" name="name" required maxlength="255" value="<?= e($edit['name'] ?? '') ?>" placeholder="Contoh: Beras Premium 5kg">
            </div>
            <div>
                <label for="sku">SKU *</label>
                <input type="text" id="sku" name="sku" required maxlength="50" value="<?= e($edit['sku'] ?? '') ?>" placeholder="Contoh: BRG-001">
            </div>
            <div>
                <label for="category">Kategori</label>
                <input type="text" id="category" name="category" maxlength="100" value="<?= e($edit['category'] ?? 'Sembako') ?>" placeholder="Sembako">
            </div>
            <div>
                <label for="unit">Satuan</label>
                <input type="text" id="unit" name="unit" maxlength="20" value="<?= e($edit['unit'] ?? 'pcs') ?>" placeholder="pcs / kg / liter">
            </div>
            <div>
                <label for="price">Harga Jual (Rp) *</label>
                <input type="number" id="price" name="price" required min="0" step="100" value="<?= e($edit['price'] ?? '') ?>">
            </div>
            <div>
                <label for="cost">Harga Modal (Rp)</label>
                <input type="number" id="cost" name="cost" min="0" step="100" value="<?= e($edit['cost'] ?? '0') ?>">
            </div>
            <div>
                <label for="stock">Stok Awal</label>
                <input type="number" id="stock" name="stock" min="0" value="<?= e($edit['stock'] ?? '0') ?>">
            </div>
            <div>
                <label for="min_stock">Stok Minimum (peringatan)</label>
                <input type="number" id="min_stock" name="min_stock" min="0" value="<?= e($edit['min_stock'] ?? '5') ?>">
            </div>
        </div>
        <button class="btn" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah Produk' ?></button>
        <?php if ($edit): ?><a class="btn btn-abu" href="produk.php">Batal</a><?php endif; ?>
    </form>
</div>

<div class="card">
    <form method="get" class="toolbar">
        <div class="cari">
            <label for="q">Cari produk</label>
            <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Nama, SKU, atau kategori...">
        </div>
        <button class="btn btn-biru" type="submit">Cari</button>
        <?php if ($q !== ''): ?><a class="btn btn-abu" href="produk.php">Reset</a><?php endif; ?>
    </form>

    <?php if (!$produk): ?>
        <p class="keranjang-kosong">Belum ada produk. Tambahkan lewat form di atas.</p>
    <?php else: ?>
    <table>
        <tr><th>Produk</th><th>Kategori</th><th class="kanan">Harga Jual</th><th class="kanan">Modal</th><th class="kanan">Stok</th><th>Aksi</th></tr>
        <?php foreach ($produk as $p): ?>
        <tr>
            <td><strong><?= e($p['name']) ?></strong><br><small><?= e($p['sku']) ?></small></td>
            <td><?= e($p['category']) ?></td>
            <td class="kanan"><?= rupiah($p['price']) ?></td>
            <td class="kanan"><?= rupiah($p['cost']) ?></td>
            <td class="kanan">
                <?php if ((int) $p['stock'] <= (int) $p['min_stock']): ?>
                    <span class="badge badge-merah"><?= (int) $p['stock'] ?> <?= e($p['unit']) ?></span>
                <?php else: ?>
                    <span class="badge badge-hijau"><?= (int) $p['stock'] ?> <?= e($p['unit']) ?></span>
                <?php endif; ?>
            </td>
            <td>
                <a class="btn btn-biru btn-kecil" href="produk.php?edit=<?= (int) $p['id'] ?>#form-produk">Edit</a>
                <a class="btn btn-abu btn-kecil" href="produk.php?edit=<?= (int) $p['id'] ?>#stok">Stok</a>
                <form method="post" action="actions/product_delete.php" style="display:inline" onsubmit="return confirm('Hapus produk <?= e($p['name']) ?>? Riwayat transaksi tetap tersimpan.')">
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <button class="btn btn-merah btn-kecil" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>

<?php if ($edit): ?>
<div class="card" id="stok">
    <h2 style="margin-top:0">Atur Stok — <?= e($edit['name']) ?></h2>
    <p>Stok saat ini: <strong><?= (int) $edit['stock'] ?> <?= e($edit['unit']) ?></strong></p>
    <form method="post" action="actions/stock_adjust.php">
        <input type="hidden" name="product_id" value="<?= (int) $edit['id'] ?>">
        <div class="form-grid">
            <div>
                <label for="type">Jenis</label>
                <select id="type" name="type">
                    <option value="masuk">Stok Masuk (beli / restock)</option>
                    <option value="keluar">Stok Keluar (rusak / hilang)</option>
                    <option value="penyesuaian">Setel Stok (opname)</option>
                </select>
            </div>
            <div>
                <label for="qty">Jumlah</label>
                <input type="number" id="qty" name="qty" required min="0" placeholder="Untuk 'Setel', isi stok akhir yang benar">
            </div>
            <div class="lebar">
                <label for="note">Catatan</label>
                <input type="text" id="note" name="note" maxlength="255" placeholder="Contoh: Restock dari supplier, opname bulanan...">
            </div>
        </div>
        <button class="btn" type="submit">Simpan Perubahan Stok</button>
    </form>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
