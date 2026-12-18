<?php
declare(strict_types=1);

require_once 'koneksi.php';

/**
 * Menyimpan alert, error per-field, dan input lama ke session lalu mengarahkan ke tujuan.
 */
function redirectWithProdukState(
    string $location,
    string $icon,
    string $title,
    string $text,
    array $errors = [],
    array $old = []
): never {
    setAlert($icon, $title, $text);

    if ($errors !== []) {
        $_SESSION['errors'] = $errors;
    }

    if ($old !== []) {
        $_SESSION['old'] = $old;
    }

    header("Location: {$location}");
    exit;
}

// 1. Pastikan request datang dari metode POST
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: index.php');
    exit;
}

// 2. Ambil input dan siapkan tujuan redirect jika terjadi kegagalan
$aksi       = $_POST['aksi'] ?? '';
$namaProduk = trim($_POST['nama_produk'] ?? '');
$hargaRaw   = trim($_POST['harga'] ?? '');
$stokRaw    = trim($_POST['stok'] ?? '');

$id = null;
if ($aksi === 'update') {
    $rawId = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
    $id = ($rawId !== false && $rawId !== null && $rawId > 0) ? $rawId : null;
}

$formTarget = ($aksi === 'update' && $id !== null)
    ? "update_produk.php?id={$id}"
    : 'index.php';

$oldInput = [
    'nama_produk' => $namaProduk,
    'harga'       => $hargaRaw,
    'stok'        => $stokRaw,
];

// 3. Validasi tiap field secara terpisah
if ($namaProduk === '') {
    redirectWithProdukState(
        $formTarget,
        'error',
        'Validasi Gagal',
        'Nama produk wajib diisi dan tidak boleh kosong.',
        ['nama_produk' => 'Nama produk wajib diisi dan tidak boleh kosong.'],
        $oldInput
    );
}

if ($hargaRaw === '') {
    redirectWithProdukState(
        $formTarget,
        'error',
        'Validasi Gagal',
        'Harga wajib diisi dan tidak boleh kosong.',
        ['harga' => 'Harga wajib diisi dan tidak boleh kosong.'],
        $oldInput
    );
}

$hargaFiltered = filter_var($hargaRaw, FILTER_VALIDATE_INT);
if ($hargaFiltered === false || $hargaFiltered < 0) {
    redirectWithProdukState(
        $formTarget,
        'error',
        'Validasi Gagal',
        'Harga harus berupa angka bulat non-negatif (minimal 0).',
        ['harga' => 'Harga harus berupa angka bulat non-negatif (minimal 0).'],
        $oldInput
    );
}

if ($stokRaw === '') {
    redirectWithProdukState(
        $formTarget,
        'error',
        'Validasi Gagal',
        'Stok wajib diisi dan tidak boleh kosong.',
        ['stok' => 'Stok wajib diisi dan tidak boleh kosong.'],
        $oldInput
    );
}

$stokFiltered = filter_var($stokRaw, FILTER_VALIDATE_INT);
if ($stokFiltered === false || $stokFiltered < 0) {
    redirectWithProdukState(
        $formTarget,
        'error',
        'Validasi Gagal',
        'Stok harus berupa angka bulat non-negatif (minimal 0).',
        ['stok' => 'Stok harus berupa angka bulat non-negatif (minimal 0).'],
        $oldInput
    );
}

$harga = (int) $hargaFiltered;
$stok  = (int) $stokFiltered;

// 4. Eksekusi aksi create atau update
try {
    if ($aksi === 'create') {
        $insertStmt = $pdo->prepare(
            'INSERT INTO produk (nama_produk, harga, stok) VALUES (:nama_produk, :harga, :stok)'
        );
        $insertStmt->execute([
            ':nama_produk' => $namaProduk,
            ':harga'       => $harga,
            ':stok'        => $stok,
        ]);

        redirectWithProdukState(
            'index.php',
            'success',
            'Berhasil!',
            'Data produk berhasil ditambahkan.'
        );
    }

    if ($aksi === 'update') {
        if ($id === null) {
            redirectWithProdukState(
                'index.php',
                'error',
                'Validasi Gagal',
                'ID Produk tidak valid.'
            );
        }

        $updateStmt = $pdo->prepare(
            'UPDATE produk SET nama_produk = :nama_produk, harga = :harga, stok = :stok WHERE id_produk = :id'
        );
        $updateStmt->execute([
            ':nama_produk' => $namaProduk,
            ':harga'       => $harga,
            ':stok'        => $stok,
            ':id'          => $id,
        ]);

        redirectWithProdukState(
            'index.php',
            'success',
            'Berhasil!',
            'Data produk berhasil diperbarui.'
        );
    }

    header('Location: index.php');
    exit;
} catch (PDOException) {
    redirectWithProdukState(
        'index.php',
        'error',
        'Kesalahan Database!',
        'Terjadi kesalahan saat memproses data produk.'
    );
}