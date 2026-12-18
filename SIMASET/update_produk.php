<?php
declare(strict_types=1);

require_once 'koneksi.php';

/**
 * Menyimpan alert ke session lalu mengarahkan kembali ke halaman utama.
 */
function redirectProdukToIndex(string $icon, string $title, string $text): never
{
    setAlert($icon, $title, $text);
    header('Location: index.php');
    exit;
}

// 1. Validasi parameter ID dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id <= 0) {
    redirectProdukToIndex('error', 'Akses Ditolak!', 'Parameter ID produk tidak valid.');
}

// 2. Ambil data produk berdasarkan ID
$stmt = $pdo->prepare('SELECT * FROM produk WHERE id_produk = :id');
$stmt->execute([':id' => $id]);
$produk = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produk) {
    redirectProdukToIndex(
        'error',
        'Data Tidak Ditemukan!',
        'Data produk dengan ID tersebut tidak ditemukan.'
    );
}

$alertData = $_SESSION['alert'] ?? null;
$errors    = $_SESSION['errors'] ?? [];
$oldInput  = $_SESSION['old'] ?? [];

unset($_SESSION['alert'], $_SESSION['errors'], $_SESSION['old']);

$namaProdukValue = $errors !== [] ? ($oldInput['nama_produk'] ?? $produk['nama_produk']) : $produk['nama_produk'];
$hargaValue      = $errors !== [] ? ($oldInput['harga'] ?? $produk['harga']) : $produk['harga'];
$stokValue       = $errors !== [] ? ($oldInput['stok'] ?? $produk['stok']) : $produk['stok'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - SIMASET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            color: #1e293b;
        }

        .navbar-simaset {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .edit-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .edit-card-header {
            background-color: #fef3c7;
            border-bottom: 1px solid #fde68a;
            color: #78350f;
            padding: 1rem 1.35rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
        }

        .btn {
            border-radius: 9px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-simaset shadow-sm mb-4 py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white" href="index.php">
            <i class="bi bi-layers text-white"></i>
            <span>SIMASET</span>
        </a>
        <span class="navbar-text text-light opacity-75 small d-none d-md-inline">
            Sistem Manajemen Multi-Tabel Sederhana
        </span>
    </div>
</nav>

<main class="container py-3 pb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="edit-card">
                <div class="edit-card-header fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-pencil"></i>
                    <span>Edit Data Produk</span>
                </div>

                <div class="card-body p-4">
                    <form action="proses_produk.php" method="POST" novalidate>
                        <input type="hidden" name="aksi" value="update">
                        <input
                            type="hidden"
                            name="id_produk"
                            value="<?= e($produk['id_produk']) ?>"
                        >

                        <div class="mb-3">
                            <label for="nama_produk" class="form-label fw-medium">
                                Nama Produk <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                                id="nama_produk"
                                name="nama_produk"
                                maxlength="100"
                                value="<?= e($namaProdukValue) ?>"
                            >
                            <?php if (isset($errors['nama_produk'])): ?>
                                <div class="invalid-feedback"><?= e($errors['nama_produk']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label fw-medium">
                                Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                                id="harga"
                                name="harga"
                                value="<?= e($hargaValue) ?>"
                            >
                            <?php if (isset($errors['harga'])): ?>
                                <div class="invalid-feedback"><?= e($errors['harga']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label for="stok" class="form-label fw-medium">
                                Stok <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                                id="stok"
                                name="stok"
                                value="<?= e($stokValue) ?>"
                            >
                            <?php if (isset($errors['stok'])): ?>
                                <div class="invalid-feedback"><?= e($errors['stok']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="index.php" class="btn btn-light border px-3">Batal</a>
                            <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    <?php if ($alertData !== null): ?>
        Swal.fire({
            icon: <?= json_encode($alertData['icon'] ?? 'info') ?>,
            title: <?= json_encode($alertData['title'] ?? '') ?>,
            text: <?= json_encode($alertData['text'] ?? '') ?>,
            confirmButtonColor: '#1d4ed8'
        });
    <?php endif; ?>
</script>
</body>
</html>