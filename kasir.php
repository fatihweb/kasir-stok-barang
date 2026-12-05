<?php
$pageTitle = 'Kasir';
$active = 'kasir';
require_once __DIR__ . '/includes/header.php';

$pdo = getPDO();
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE :q OR sku LIKE :q ORDER BY name ASC");
    $stmt->execute(['q' => '%' . $q . '%']);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY name ASC");
}
$produk = $stmt->fetchAll();
?>
<h1>Kasir</h1>
<p class="sub">Klik produk untuk masuk ke keranjang, lalu selesaikan pembayaran.</p>

<div class="kasir-layout">
    <div class="card">
        <form method="get" class="toolbar">
            <div class="cari">
                <label for="q">Cari produk / SKU</label>
                <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Contoh: beras, BRG-001...">
            </div>
            <button class="btn btn-biru" type="submit">Cari</button>
            <?php if ($q !== ''): ?><a class="btn btn-abu" href="kasir.php">Reset</a><?php endif; ?>
        </form>

        <?php if (!$produk): ?>
            <p class="keranjang-kosong">Produk tidak ditemukan. <a href="produk.php">Tambah produk dulu</a>.</p>
        <?php else: ?>
        <div class="grid-produk">
            <?php foreach ($produk as $p): ?>
            <button type="button" class="produk-item"
                    data-id="<?= (int) $p['id'] ?>"
                    data-nama="<?= e($p['name']) ?>"
                    data-harga="<?= (int) $p['price'] ?>"
                    data-stok="<?= (int) $p['stock'] ?>"
                    <?= (int) $p['stock'] <= 0 ? 'disabled' : '' ?>>
                <div class="nama"><?= e($p['name']) ?></div>
                <div class="harga"><?= rupiah($p['price']) ?></div>
                <div class="stok">Stok: <?= (int) $p['stock'] ?> <?= e($p['unit']) ?></div>
                <?php if ((int) $p['stock'] <= 0): ?><div class="stok"><strong>Habis</strong></div><?php endif; ?>
            </button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 style="margin-top:0">Keranjang</h2>
        <div id="daftar-keranjang"><p class="keranjang-kosong">Keranjang masih kosong.</p></div>
        <div class="total-baris"><span>Total</span><span id="total">Rp0</span></div>

        <label>Metode Pembayaran</label>
        <div class="metode" id="metode">
            <button type="button" data-metode="Tunai" class="pilih">Tunai</button>
            <button type="button" data-metode="QRIS">QRIS</button>
            <button type="button" data-metode="Transfer">Transfer</button>
            <button type="button" data-metode="Kartu">Kartu</button>
        </div>

        <div id="bayar-tunai">
            <label for="uang-bayar">Uang Bayar (Rp)</label>
            <input type="number" id="uang-bayar" min="0" step="500" placeholder="0">
            <p style="margin-top:8px">Kembalian: <span class="kembalian" id="kembalian">Rp0</span></p>
        </div>

        <button class="btn btn-blok" id="btn-bayar" type="button">💾 Simpan Transaksi</button>
        <button class="btn btn-abu btn-blok" id="btn-kosongkan" type="button" style="margin-top:8px">Kosongkan Keranjang</button>
        <p id="pesan" style="margin-top:10px;font-weight:600"></p>
    </div>
</div>

<div class="card" id="struk" style="display:none">
    <h2 style="margin-top:0">✅ Transaksi Berhasil</h2>
    <div class="struk" id="isi-struk"></div>
    <p style="margin-top:12px"><a class="btn" href="riwayat.php">Lihat Riwayat</a>
    <a class="btn btn-abu" href="kasir.php">Transaksi Baru</a></p>
</div>

<script>
const keranjang = {}; // id -> {nama, harga, qty, stok}
let metode = 'Tunai';
const fmt = n => 'Rp' + Number(n).toLocaleString('id-ID');

function renderKeranjang() {
    const wadah = document.getElementById('daftar-keranjang');
    const ids = Object.keys(keranjang);
    let total = 0;
    if (!ids.length) {
        wadah.innerHTML = '<p class="keranjang-kosong">Keranjang masih kosong.</p>';
    } else {
        wadah.innerHTML = ids.map(id => {
            const it = keranjang[id];
            total += it.harga * it.qty;
            return `<div class="barang-keranjang">
                <div><strong>${it.nama}</strong><br><small>${fmt(it.harga)} x ${it.qty} = ${fmt(it.harga * it.qty)}</small></div>
                <div class="qty-kontrol">
                    <button type="button" onclick="ubahQty(${id}, -1)">−</button>
                    <span>${it.qty}</span>
                    <button type="button" onclick="ubahQty(${id}, 1)">+</button>
                    <button type="button" onclick="hapusItem(${id})" title="Hapus">🗑</button>
                </div>
            </div>`;
        }).join('');
    }
    document.getElementById('total').textContent = fmt(total);
    hitungKembalian();
    return total;
}

function hitungKembalian() {
    const total = Object.values(keranjang).reduce((s, it) => s + it.harga * it.qty, 0);
    const bayar = Number(document.getElementById('uang-bayar').value || 0);
    const el = document.getElementById('kembalian');
    if (metode === 'Tunai') {
        const kembali = bayar - total;
        el.textContent = fmt(Math.max(kembali, 0));
        el.classList.toggle('kurang', kembali < 0);
    } else {
        el.textContent = 'Rp0 (non-tunai)';
        el.classList.remove('kurang');
    }
}

function ubahQty(id, delta) {
    const it = keranjang[id];
    if (!it) return;
    it.qty += delta;
    if (it.qty <= 0) delete keranjang[id];
    if (it.qty > it.stok) { it.qty = it.stok; alert('Jumlah melebihi stok (' + it.stok + ')'); }
    renderKeranjang();
}
function hapusItem(id) { delete keranjang[id]; renderKeranjang(); }

document.querySelectorAll('.produk-item').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const stok = Number(btn.dataset.stok);
        if (!keranjang[id]) keranjang[id] = { nama: btn.dataset.nama, harga: Number(btn.dataset.harga), qty: 0, stok };
        if (keranjang[id].qty >= stok) { alert('Stok tidak mencukupi (' + stok + ')'); return; }
        keranjang[id].qty++;
        renderKeranjang();
    });
});

document.querySelectorAll('#metode button').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('#metode button').forEach(b => b.classList.remove('pilih'));
        btn.classList.add('pilih');
        metode = btn.dataset.metode;
        document.getElementById('bayar-tunai').style.display = metode === 'Tunai' ? '' : 'none';
        hitungKembalian();
    });
});
document.getElementById('uang-bayar').addEventListener('input', hitungKembalian);
document.getElementById('btn-kosongkan').addEventListener('click', () => {
    Object.keys(keranjang).forEach(k => delete keranjang[k]);
    renderKeranjang();
});

document.getElementById('btn-bayar').addEventListener('click', async () => {
    const items = Object.entries(keranjang).map(([id, it]) => ({ id: Number(id), qty: it.qty }));
    const pesan = document.getElementById('pesan');
    if (!items.length) { pesan.textContent = 'Keranjang masih kosong.'; pesan.style.color = 'red'; return; }
    const total = items.reduce((s, it) => s + keranjang[it.id].harga * it.qty, 0);
    const bayar = metode === 'Tunai' ? Number(document.getElementById('uang-bayar').value || 0) : total;
    if (metode === 'Tunai' && bayar < total) { pesan.textContent = 'Uang bayar kurang dari total.'; pesan.style.color = 'red'; return; }
    pesan.textContent = 'Menyimpan...'; pesan.style.color = '';
    try {
        const res = await fetch('actions/checkout.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ items, payment_method: metode, amount_paid: bayar })
        });
        const data = await res.json();
        if (!data.ok) throw new Error(data.error || 'Gagal menyimpan transaksi.');
        document.getElementById('isi-struk').innerHTML =
            'Invoice: ' + data.invoice + '<br>Waktu: ' + data.created_at +
            '<hr>' + data.items.map(i => i.nama + ' x' + i.qty + ' — ' + fmt(i.subtotal)).join('<br>') +
            '<hr>Total: ' + fmt(data.total) + '<br>Bayar (' + metode + '): ' + fmt(data.amount_paid) +
            '<br>Kembalian: ' + fmt(data.change_amount);
        document.getElementById('struk').style.display = '';
        document.getElementById('struk').scrollIntoView({ behavior: 'smooth' });
        Object.keys(keranjang).forEach(k => delete keranjang[k]);
        document.getElementById('uang-bayar').value = '';
        renderKeranjang();
        pesan.textContent = '';
    } catch (err) {
        pesan.textContent = err.message; pesan.style.color = 'red';
    }
});
renderKeranjang();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
