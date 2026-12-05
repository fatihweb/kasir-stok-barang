# Kasir & Stok Barang — PHP + MySQL (Laragon)

Website kasir toko dengan database MySQL. Dibuat dengan PHP native (tanpa framework),
pakai PDO + prepared statement supaya aman dari SQL injection.

## Fitur

- **Beranda** — total penjualan hari ini, nilai stok, peringatan stok menipis, transaksi terakhir
- **Kasir** — klik produk masuk keranjang, atur jumlah, bayar Tunai / QRIS / Transfer / Kartu, hitung kembalian otomatis, stok otomatis berkurang
- **Produk** — tambah / edit / hapus produk (nama, SKU, kategori, satuan, harga jual, harga modal, stok, stok minimum), plus stok masuk / keluar / setel (opname) dengan catatan
- **Riwayat** — daftar transaksi + struk detail, dan log pergerakan stok

## Yang dibutuhkan

- Laragon (sudah terpasang di laptop kamu)
- VS Code (untuk edit kode kalau mau diubah)

## Cara instalasi di Laragon

### 1. Copy folder proyek

Copy seluruh isi folder ini ke:

```
C:\laragon\www\kasir
```

Sehingga strukturnya jadi seperti ini:

```
C:\laragon\www\kasir\
├── index.php
├── kasir.php
├── produk.php
├── riwayat.php
├── database.sql
├── README_LARAGON.md
├── config\
│   └── database.php
├── includes\
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── actions\
│   ├── checkout.php
│   ├── product_save.php
│   ├── product_delete.php
│   └── stock_adjust.php
└── assets\
    └── style.css
```

### 2. Jalankan Laragon

Buka Laragon, klik **Start All**. Pastikan Apache dan MySQL menyala (hijau).

### 3. Buat database lewat phpMyAdmin

1. Di Laragon, klik tombol **Database** (membuka phpMyAdmin di browser).
2. Klik tab **Import** di menu atas.
3. Klik **Choose File**, pilih file `database.sql` dari folder `C:\laragon\www\kasir`.
4. Klik **Go** / **Import** di bawah.
5. Pastikan database `kasir_db` muncul di panel kiri, dengan 4 tabel:
   `products`, `transactions`, `transaction_items`, `stock_movements`.
6. Tabel `products` sudah berisi 8 produk contoh toko kelontong.
   Kalau mau mulai dari toko kosong, hapus isi tabel `products` lewat phpMyAdmin.

### 4. Buka websitenya

Ketik di browser:

```
http://kasir.test
```

Kalau `kasir.test` tidak jalan, pakai alamat ini:

```
http://localhost/kasir
```

## Pengaturan koneksi database

File `config/database.php` sudah disetel sesuai standar Laragon:

```php
host     : localhost
database : kasir_db
user     : root
password : (kosong)
```

Kalau MySQL kamu pakai user/password lain, ubah nilai di file itu saja.

## Cara pakai (alur cepat)

1. Buka **Produk** — cek 8 produk contoh, tambah produk sendiri kalau perlu.
2. Buka **Kasir** — klik produk, atur jumlah, pilih metode bayar, isi uang bayar (untuk Tunai), klik **Simpan Transaksi**.
3. Buka **Beranda** — lihat penjualan hari ini dan stok yang menipis.
4. Buka **Riwayat** — lihat daftar transaksi, klik **Struk** untuk detail, dan tab **Pergerakan Stok** untuk log stok.

## Troubleshooting

| Masalah | Solusi |
|---|---|
| `kasir.test` tidak bisa dibuka | Coba `http://localhost/kasir`. Pastikan Laragon sudah **Start All**. |
| Error `could not find driver` / koneksi gagal | Pastikan MySQL di Laragon menyala, dan database `kasir_db` sudah di-import dari `database.sql`. |
| Halaman putih / error SQL | Cek `config/database.php` — pastikan nama database `kasir_db`, user `root`, password kosong. |
| Produk contoh tidak muncul | Import ulang `database.sql` di phpMyAdmin (centang dulu database `kasir_db` sebelum import). |

## Catatan

- Semua data tersimpan permanen di MySQL, tidak hilang saat browser ditutup.
- Tidak ada dependensi online: tampilan memakai CSS sendiri, jadi tetap jalan tanpa internet.
- Butuh login admin / multi-user / cetak struk ke printer? Itu bisa ditambahkan nanti — kabari saja.
