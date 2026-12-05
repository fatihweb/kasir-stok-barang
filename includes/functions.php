<?php
/**
 * Helper umum — Kasir & Stok Barang
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

/** Format angka menjadi Rupiah, contoh: Rp15.000 */
function rupiah($angka): string
{
    return 'Rp' . number_format((float) $angka, 0, ',', '.');
}

/** Escape output HTML (anti-XSS). */
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

/** Pesan kilat (flash message) yang tampil sekali setelah redirect. */
function setFlash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Nomor invoice otomatis, contoh: INV-20261205-0001 */
function buatInvoice(PDO $pdo): string
{
    $tanggal = date('Ymd');
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM transactions WHERE DATE(created_at) = CURDATE()");
    $stmt->execute();
    $urutan = (int) $stmt->fetchColumn() + 1;
    return sprintf('INV-%s-%04d', $tanggal, $urutan);
}
