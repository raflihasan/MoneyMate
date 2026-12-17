<?php
/**
 * Proses simpan pengeluaran.
 *
 * Hanya menerima metode POST, memvalidasi seluruh input di server
 * (aturan sama dengan update.php melalui validasiPengeluaran()),
 * lalu menyimpan data ke tabel table_pengeluaran.
 */
session_start();
require_once __DIR__ . '/config/database.php';

// Tolak akses selain POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Validasi seluruh input di server (termasuk jumlah minimal Rp1.000).
$hasil = validasiPengeluaran($_POST);
$data = $hasil['data'];
$errors = $hasil['errors'];

// Jika ada kesalahan, kembalikan ke formulir dengan data lama.
if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;
    header('Location: index.php');
    exit;
}

// Simpan data dengan prepared statement (aman dari SQL Injection).
try {
    $pdo = getDatabase();
    $stmt = $pdo->prepare(
        'INSERT INTO table_pengeluaran
            (nama_pengeluaran, kategori, jumlah, tanggal_pengeluaran, catatan, created_at)
         VALUES
            (:nama, :kategori, :jumlah, :tanggal, :catatan, :created_at)'
    );
    $stmt->execute([
        ':nama'       => $data['nama_pengeluaran'],
        ':kategori'   => $data['kategori'],
        ':jumlah'     => (float) $data['jumlah'],
        ':tanggal'    => $data['tanggal_pengeluaran'],
        ':catatan'    => $data['catatan'] === '' ? null : $data['catatan'],
        ':created_at' => date('Y-m-d H:i:s'),
    ]);

    $_SESSION['success'] = [
        'nama_pengeluaran'    => $data['nama_pengeluaran'],
        'kategori'            => $data['kategori'],
        'jumlah'              => (float) $data['jumlah'],
        'tanggal_pengeluaran' => $data['tanggal_pengeluaran'],
        'catatan'             => $data['catatan'],
    ];
} catch (PDOException $e) {
    $_SESSION['errors'] = ['Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'];
    $_SESSION['old'] = $data;
}

header('Location: index.php');
exit;
