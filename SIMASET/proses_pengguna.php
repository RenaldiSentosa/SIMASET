<?php
declare(strict_types=1);

require_once 'koneksi.php';

/**
 * Menyimpan alert, error per-field, dan input lama ke session lalu mengarahkan ke tujuan.
 */
function redirectWithFormState(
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

/**
 * Mengecek apakah email sudah dipakai oleh pengguna lain.
 */
function isEmailTaken(PDO $pdo, string $email, ?int $excludeId = null): bool
{
    if ($excludeId !== null) {
        $stmt = $pdo->prepare(
            'SELECT id_pengguna FROM pengguna WHERE email = :email AND id_pengguna != :id'
        );
        $stmt->execute([
            ':email' => $email,
            ':id'    => $excludeId,
        ]);

        return (bool) $stmt->fetch();
    }

    $stmt = $pdo->prepare('SELECT id_pengguna FROM pengguna WHERE email = :email');
    $stmt->execute([':email' => $email]);

    return (bool) $stmt->fetch();
}

// 1. Pastikan request datang dari metode POST
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: index.php');
    exit;
}

// 2. Ambil input dan siapkan tujuan redirect jika terjadi kegagalan
$aksi  = $_POST['aksi'] ?? '';
$nama  = trim($_POST['nama'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));

$id = null;
if ($aksi === 'update') {
    $rawId = filter_input(INPUT_POST, 'id_pengguna', FILTER_VALIDATE_INT);
    $id = ($rawId !== false && $rawId !== null && $rawId > 0) ? $rawId : null;
}

$formTarget = ($aksi === 'update' && $id !== null)
    ? "update_pengguna.php?id={$id}"
    : 'index.php';

$oldInput = [
    'nama'  => $nama,
    'email' => trim($_POST['email'] ?? ''),
];

// 3. Validasi nama & email secara terpisah
if ($nama === '') {
    redirectWithFormState(
        $formTarget,
        'error',
        'Validasi Gagal',
        'Nama wajib diisi dan tidak boleh kosong.',
        ['nama' => 'Nama wajib diisi dan tidak boleh kosong.'],
        $oldInput
    );
}

if ($email === '') {
    redirectWithFormState(
        $formTarget,
        'error',
        'Validasi Gagal',
        'Email wajib diisi dan tidak boleh kosong.',
        ['email' => 'Email wajib diisi dan tidak boleh kosong.'],
        $oldInput
    );
}

$isValidEmail = filter_var($email, FILTER_VALIDATE_EMAIL) !== false
    && preg_match('/^[a-z0-9._%+-]+@ipwija\.ac\.id$/', $email) === 1;

if (!$isValidEmail) {
    redirectWithFormState(
        $formTarget,
        'error',
        'Validasi Gagal',
        'Email harus menggunakan domain @ipwija.ac.id (contoh: nama@ipwija.ac.id).',
        ['email' => 'Email harus menggunakan domain @ipwija.ac.id (contoh: nama@ipwija.ac.id).'],
        $oldInput
    );
}

// 4. Eksekusi aksi create atau update
try {
    if ($aksi === 'create') {
        if (isEmailTaken($pdo, $email)) {
            redirectWithFormState(
                $formTarget,
                'error',
                'Validasi Gagal',
                'Email sudah digunakan oleh pengguna lain.',
                ['email' => 'Email sudah digunakan oleh pengguna lain.'],
                $oldInput
            );
        }

        $insertStmt = $pdo->prepare('INSERT INTO pengguna (nama, email) VALUES (:nama, :email)');
        $insertStmt->execute([
            ':nama'  => $nama,
            ':email' => $email,
        ]);

        redirectWithFormState(
            'index.php',
            'success',
            'Berhasil!',
            'Data pengguna berhasil ditambahkan.'
        );
    }

    if ($aksi === 'update') {
        if ($id === null) {
            redirectWithFormState(
                'index.php',
                'error',
                'Validasi Gagal',
                'ID Pengguna tidak valid.'
            );
        }

        if (isEmailTaken($pdo, $email, $id)) {
            redirectWithFormState(
                $formTarget,
                'error',
                'Validasi Gagal',
                'Email sudah digunakan oleh pengguna lain.',
                ['email' => 'Email sudah digunakan oleh pengguna lain.'],
                $oldInput
            );
        }

        $updateStmt = $pdo->prepare(
            'UPDATE pengguna SET nama = :nama, email = :email WHERE id_pengguna = :id'
        );
        $updateStmt->execute([
            ':nama'  => $nama,
            ':email' => $email,
            ':id'    => $id,
        ]);

        redirectWithFormState(
            'index.php',
            'success',
            'Berhasil!',
            'Data pengguna berhasil diperbarui.'
        );
    }

    header('Location: index.php');
    exit;
} catch (PDOException) {
    redirectWithFormState(
        'index.php',
        'error',
        'Kesalahan Database!',
        'Terjadi kesalahan saat memproses data pengguna.'
    );
}