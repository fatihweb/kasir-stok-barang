# Kasir & Stok Barang — Versi Laravel 11

**INI ADALAH PENGGANTI versi PHP native sebelumnya, BUKAN project berdampingan.**
Jangan dicampur dengan folder `kasir-php-mysql` / repo PHP native lama. Versi ini
menggantikan seluruh kode PHP native di repo `fatihweb/kasir-stok-barang`.

- Nama aplikasi tetap: **Kasir & Stok Barang**
- Database tetap: **kasir_db** (MySQL, tabel `products`, `transactions`, `transaction_items`, `stock_movements`)
- Data contoh tetap sama: 8 produk toko kelontong, Telur Ayam stok 4 (di bawah minimum 5) supaya peringatan stok menipis terlihat.

## Yang ada di sini

- Dashboard: penjualan hari ini, nilai stok, peringatan stok menipis, transaksi terakhir
- Kasir: klik produk ke keranjang, atur jumlah, Tunai / QRIS / Transfer / Kartu, hitung kembalian otomatis, stok otomatis berkurang (transaksi database atomik)
- Produk: tambah / edit / hapus produk, stok masuk / keluar / setel dengan catatan
- Riwayat: daftar penjualan + struk detail, dan log pergerakan stok
- Tidak butuh `npm run build` — tampilan memakai Tailwind via CDN, CSS sendiri saja.

## Cara menjalankan di Laragon (Windows)

Pastikan Laragon sudah Start All, dan PHP 8.2+ + Composer sudah terpasang
(Laragon biasanya sudah menyertakan keduanya; cek di terminal: `php -v` dan `composer --version`).

1. **Copy / clone project ini ke Laragon**
   ```powershell
   # kalau dari ZIP: extract, lalu copy foldernya ke:
   C:\laragon\www\kasir-laravel
   # kalau dari Git: clone ke C:\laragon\www\kasir-laravel
   ```

2. **Install dependensi Laravel**
   ```powershell
   cd C:\laragon\www\kasir-laravel
   composer install
   ```

3. **Siapkan file environment**
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
   Isi `.env` sudah benar untuk Laragon: `DB_DATABASE=kasir_db`, `DB_USERNAME=root`, `DB_PASSWORD=` (kosong).

4. **Buat database**
   Buka phpMyAdmin (Laragon → Database), buat database baru bernama `kasir_db`.
   Atau, kalau database `kasir_db` dari versi PHP native masih ada, **tidak perlu dibuat
   ulang** — tapi tabel lamanya akan dipakai ulang oleh migrasi. Supaya bersih, hapus
   dulu tabel `products`, `transactions`, `transaction_items`, `stock_movements`
   (dan `migrations` bila ada) dari `kasir_db` lama, lalu lanjut ke langkah 5.

5. **Migrasi + isi data contoh**
   ```powershell
   php artisan migrate --seed
   ```

6. **Buka di browser**
   - `http://kasir-laravel.test` (Laragon akan membuatkan host ini otomatis dari nama folder)
   - atau `http://localhost/kasir-laravel`

## Mengganti versi PHP native di GitHub

Versi Laravel ini **menggantikan** repo `fatihweb/kasir-stok-barang`. Jangan commit
bersamaan dengan file PHP native lama. File-file PHP native lama yang **harus dihapus
dari repo** saat penggantian:

- `index.php`
- `kasir.php`
- `produk.php`
- `riwayat.php`
- `database.sql` (diganti oleh migrasi + seeder Laravel di `database/`)
- `README_LARAGON.md` (diganti oleh `README_LARAVEL.md` ini)
- `config/database.php`
- `includes/functions.php`
- `includes/header.php`
- `includes/footer.php`
- `actions/checkout.php`
- `actions/product_save.php`
- `actions/product_delete.php`
- `actions/stock_adjust.php`
- `assets/style.css`

Yang **boleh tetap** (bukan kode PHP native, dan masih relevan):
- `README.md` bawaan GitHub — boleh dipertahankan atau diganti isinya dengan ringkasan project Laravel.

Setelah file-file di atas dihapus, barulah isi repo dengan seluruh isi folder
`kasir-laravel` ini (termasuk `composer.json`, `artisan`, `bootstrap/`, `config/`,
`app/`, `database/`, `resources/`, `routes/`, `public/`), **tanpa** folder `vendor/`
dan tanpa file `.env` (keduanya ada di `.gitignore`).

## Catatan

- File `.env` berisi konfigurasi lokal — jangan di-commit ke GitHub.
- Folder `vendor/` dibuat oleh `composer install` di laptop kamu, jangan di-commit.
- Kalau `composer install` gagal karena PHP di terminal bukan PHP Laragon, jalankan
  dari terminal Laragon (klik kanan Laragon → Terminal) atau tambahkan PHP Laragon
  ke PATH Windows.
