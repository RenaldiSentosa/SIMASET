<?php
declare(strict_types=1);

require_once 'koneksi.php';

/**
 * Menyimpan pesan notifikasi lalu mengarahkan kembali ke halaman utama.
 */
function redirectWithAlert(string $type, string $title, string $message): never
{
    setAlert($type, $title, $message);
    header('Location: index.php');
    exit;
}

// 1. Whitelist tabel & primary key yang diizinkan
$allowedTables = [
    'pengguna' => 'id_pengguna',
    'produk'   => 'id_produk',
];

// 2. Ambil dan validasi parameter GET
$table = $_GET['table'] ?? '';
$id    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (
    !array_key_exists($table, $allowedTables)
    || $id === null
    || $id === false
    || $id <= 0
) {
    redirectWithAlert(
        'error',
        'Parameter Tidak Valid!',
        'Gagal menghapus data karena parameter tabel atau ID tidak lengkap/tidak valid.'
    );
}

$primaryKey = $allowedTables[$table];

// 3. Cek keberadaan data dan eksekusi penghapusan
try {
    $cekStmt = $pdo->prepare("SELECT {$primaryKey} FROM {$table} WHERE {$primaryKey} = :id");
    $cekStmt->execute([':id' => $id]);

    if (!$cekStmt->fetch()) {
        redirectWithAlert(
            'error',
            'Data Tidak Ditemukan!',
            'Data yang ingin dihapus tidak ditemukan di database.'
        );
    }

    $deleteStmt = $pdo->prepare("DELETE FROM {$table} WHERE {$primaryKey} = :id");
    $deleteStmt->execute([':id' => $id]);

    redirectWithAlert(
        'success',
        'Terhapus!',
        'Data berhasil dihapus secara permanen.'
    );
} catch (PDOException) {
    redirectWithAlert(
        'error',
        'Gagal Menghapus!',
        'Terjadi kesalahan pada database saat menghapus data.'
    );
}