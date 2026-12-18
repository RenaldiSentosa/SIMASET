<?php
declare(strict_types=1);

require_once 'koneksi.php';

// Ambil data pengguna dan produk untuk ditampilkan di tabel utama
$dataPengguna = $pdo
    ->query('SELECT * FROM pengguna ORDER BY id_pengguna DESC')
    ->fetchAll(PDO::FETCH_ASSOC);

$dataProduk = $pdo
    ->query('SELECT * FROM produk ORDER BY id_produk DESC')
    ->fetchAll(PDO::FETCH_ASSOC);

$alertData = $_SESSION['alert'] ?? null;
$errors    = $_SESSION['errors'] ?? [];
$oldInput  = $_SESSION['old'] ?? [];

unset($_SESSION['alert'], $_SESSION['errors'], $_SESSION['old']);

$hasPenggunaError = isset($errors['nama']) || isset($errors['email']);
$hasProdukError   = isset($errors['nama_produk']) || isset($errors['harga']) || isset($errors['stok']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMASET - Sistem Manajemen Multi-Tabel Sederhana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --simaset-navy: #0f172a;
            --simaset-blue: #1d4ed8;
            --simaset-emerald: #047857;
            --simaset-amber-soft: #fef3c7;
            --simaset-amber-border: #fcd34d;
            --simaset-amber-text: #92400e;
            --simaset-surface: #f8fafc;
            --simaset-border: #e2e8f0;
        }

        body {
            background-color: var(--simaset-surface);
            color: #1e293b;
        }

        .navbar-simaset {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .main-card {
            background: #ffffff;
            border: 1px solid var(--simaset-border);
            border-radius: 14px;
            box-shadow: 0 3px 14px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .main-card .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid var(--simaset-border);
            padding: 1rem 1.35rem;
        }

        .btn-tambah-seragam {
            min-width: 175px;
            height: 38px;
            padding: 0 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            white-space: nowrap;
            border-radius: 9px;
            font-weight: 500;
            font-size: 0.875rem;
        }

        .table {
            table-layout: fixed;
            width: 100%;
        }

        .table thead th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
            padding: 0.75rem 1rem;
            border-bottom-width: 1px;
        }

        .table tbody td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .table tbody tr {
            transition: background-color 0.15s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .btn-edit-soft {
            background-color: var(--simaset-amber-soft);
            border: 1px solid var(--simaset-amber-border);
            color: var(--simaset-amber-text);
        }

        .btn-edit-soft:hover,
        .btn-edit-soft:focus {
            background-color: #fde68a;
            border-color: #f59e0b;
            color: #78350f;
        }

        .modal-content {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18);
        }

        .modal-header {
            border-bottom: 1px solid var(--simaset-border);
            padding: 1rem 1.35rem;
        }

        .modal-footer {
            border-top: 1px solid var(--simaset-border);
            padding: 0.85rem 1.35rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<!-- Navbar -->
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

<!-- Konten Utama -->
<main class="container pb-5">
    <div class="row g-4">

        <!-- Card Data Pengguna -->
        <section class="col-12">
            <div class="main-card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-person text-primary"></i>
                            <span>Data Pengguna</span>
                        </h5>
                        <small class="text-muted">Kelola akun internal berdomain @ipwija.ac.id</small>
                    </div>
                    <button
                        type="button"
                        class="btn btn-primary btn-tambah-seragam"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahPengguna"
                    >
                        <i class="bi bi-plus-lg"></i>
                        <span>Tambah Pengguna</span>
                    </button>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">ID</th>
                                    <th style="width: 30%;">Nama Pengguna</th>
                                    <th style="width: 38%;">Email</th>
                                    <th style="width: 22%;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($dataPengguna !== []): ?>
                                    <?php foreach ($dataPengguna as $u): ?>
                                        <tr>
                                            <td class="fw-semibold text-secondary">#<?= e($u['id_pengguna']) ?></td>
                                            <td class="fw-medium"><?= e($u['nama']) ?></td>
                                            <td>
                                                <span class="badge rounded-pill text-bg-light border text-dark fw-normal px-3 py-2">
                                                    <?= e($u['email']) ?>
                                                </span>
                                            </td>
                                            <td class="text-center text-nowrap">
                                                <a
                                                    href="update_pengguna.php?id=<?= (int) $u['id_pengguna'] ?>"
                                                    class="btn btn-edit-soft btn-sm me-1 px-2 py-1"
                                                >
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-danger btn-sm btn-hapus px-2 py-1"
                                                    data-id="<?= (int) $u['id_pengguna'] ?>"
                                                    data-table="pengguna"
                                                    data-nama="<?= e($u['nama']) ?>"
                                                >
                                                    <i class="bi bi-trash3"></i> Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block mb-1 opacity-50"></i>
                                            Tidak ada data pengguna...
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- Card Data Produk -->
        <section class="col-12">
            <div class="main-card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-archive text-success"></i>
                            <span>Data Produk</span>
                        </h5>
                        <small class="text-muted">Daftar item, harga satuan, dan ketersediaan stok</small>
                    </div>
                    <button
                        type="button"
                        class="btn btn-success btn-tambah-seragam"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambahProduk"
                    >
                        <i class="bi bi-plus-lg"></i>
                        <span>Tambah Produk</span>
                    </button>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">ID</th>
                                    <th style="width: 30%;">Nama Produk</th>
                                    <th style="width: 22%;">Harga</th>
                                    <th style="width: 16%;">Stok</th>
                                    <th style="width: 22%;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($dataProduk !== []): ?>
                                    <?php foreach ($dataProduk as $p): ?>
                                        <?php $stokAngka = (int) $p['stok']; ?>
                                        <tr>
                                            <td class="fw-semibold text-secondary">#<?= e($p['id_produk']) ?></td>
                                            <td class="fw-medium"><?= e($p['nama_produk']) ?></td>
                                            <td class="fw-semibold text-dark">
                                                Rp <?= number_format((float) $p['harga'], 0, ',', '.') ?>
                                            </td>
                                            <td>
                                                <?php if ($stokAngka > 0): ?>
                                                    <span class="badge rounded-pill text-bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                                        <?= e($stokAngka) ?> unit
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge rounded-pill text-bg-secondary-subtle text-secondary border px-3 py-2">
                                                        0 unit
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center text-nowrap">
                                                <a
                                                    href="update_produk.php?id=<?= (int) $p['id_produk'] ?>"
                                                    class="btn btn-edit-soft btn-sm me-1 px-2 py-1"
                                                >
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-danger btn-sm btn-hapus px-2 py-1"
                                                    data-id="<?= (int) $p['id_produk'] ?>"
                                                    data-table="produk"
                                                    data-nama="<?= e($p['nama_produk']) ?>"
                                                >
                                                    <i class="bi bi-trash3"></i> Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block mb-1 opacity-50"></i>
                                            Tidak ada data produk...
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

    </div>
</main>

<!-- Modal Tambah Pengguna -->
<div class="modal fade" id="modalTambahPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="proses_pengguna.php" method="POST" class="modal-content" novalidate>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-person-plus text-primary me-2"></i>Tambah Pengguna Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="aksi" value="create">

                <div class="mb-3">
                    <label for="nama" class="form-label fw-medium">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                        id="nama"
                        name="nama"
                        maxlength="100"
                        value="<?= e($oldInput['nama'] ?? '') ?>"
                        placeholder="Contoh: Wawan"
                    >
                    <?php if (isset($errors['nama'])): ?>
                        <div class="invalid-feedback"><?= e($errors['nama']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-2">
                    <label for="email" class="form-label fw-medium">
                        Email <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        id="email"
                        name="email"
                        maxlength="100"
                        value="<?= e($oldInput['email'] ?? '') ?>"
                        placeholder="Contoh: Wawan@Ipwija.ac.id"
                    >
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="proses_produk.php" method="POST" class="modal-content" novalidate>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-plus-circle text-success me-2"></i>Tambah Produk Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="aksi" value="create">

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
                        value="<?= e($oldInput['nama_produk'] ?? '') ?>"
                        placeholder="Contoh: Macbook Pro 1 Tb"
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
                        value="<?= e($oldInput['harga'] ?? '') ?>"
                        placeholder="Contoh: 10000000"
                    >
                    <?php if (isset($errors['harga'])): ?>
                        <div class="invalid-feedback"><?= e($errors['harga']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-2">
                    <label for="stok" class="form-label fw-medium">
                        Stok <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                        id="stok"
                        name="stok"
                        value="<?= e($oldInput['stok'] ?? '') ?>"
                        placeholder="Contoh: 5"
                    >
                    <?php if (isset($errors['stok'])): ?>
                        <div class="invalid-feedback"><?= e($errors['stok']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success px-4">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Konfirmasi hapus data menggunakan SweetAlert2
    document.querySelectorAll('.btn-hapus').forEach((button) => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            const table = button.dataset.table;
            const nama = button.dataset.nama;

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus data "${nama}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const params = new URLSearchParams({ table, id });
                    window.location.href = `delete.php?${params.toString()}`;
                }
            });
        });
    });

    // Buka kembali modal sesuai jenis error validasi
    <?php if ($hasPenggunaError): ?>
        const modalTambahPenggunaEl = document.getElementById('modalTambahPengguna');
        if (modalTambahPenggunaEl) {
            bootstrap.Modal.getOrCreateInstance(modalTambahPenggunaEl).show();
        }
    <?php elseif ($hasProdukError): ?>
        const modalTambahProdukEl = document.getElementById('modalTambahProduk');
        if (modalTambahProdukEl) {
            bootstrap.Modal.getOrCreateInstance(modalTambahProdukEl).show();
        }
    <?php endif; ?>

    // Tampilkan notifikasi session jika tersedia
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