<?php
declare(strict_types=1);

// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi koneksi database
$dbHost = 'localhost';
$dbName = 'db_simaset';
$dbUser = 'root';
$dbPass = '';
$dbCharset = 'utf8mb4';

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";
$pdoOptions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Inisialisasi koneksi PDO
try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $pdoOptions);
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}

/**
 * Menyimpan data notifikasi alert ke session.
 */
function setAlert(string $icon, string $title, string $text): void
{
    $_SESSION['alert'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text,
    ];
}

/**
 * Mengamankan output string HTML agar terhindar dari XSS.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}