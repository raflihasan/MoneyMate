<?php
/**
 * Proses simpan pengeluaran.
 *
 * Hanya menerima metode POST, memvalidasi seluruh input di server,
 * lalu menyimpan data ke tabel table_pengeluaran.
 */
session_start();
require_once __DIR__ . '/config/database.php';

// Tolak akses selain POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$kategoriList = kategoriPengeluaran();

// Ambil input dan rapikan spasi.
$nama     = trim((string) ($_POST['nama_pengeluaran'] ?? ''));
$kategori = trim((string) ($_POST['kategori'] ?? ''));
$jumlahRaw = trim((string) ($_POST['jumlah'] ?? ''));
$tanggal  = trim((string) ($_POST['tanggal_pengeluaran'] ?? ''));
$catatan  = trim((string) ($_POST['catatan'] ?? ''));

$errors = [];

// 1. Nama pengeluaran wajib diisi.
if ($nama === '') {
    $errors[] = 'Nama pengeluaran wajib diisi.';
} elseif (mb_strlen($nama) > 150) {
    $errors[] = 'Nama pengeluaran maksimal 150 karakter.';
}

// 2. Kategori harus salah satu pilihan yang tersedia.
if ($kategori === '') {
    $errors[] = 'Kategori pengeluaran wajib dipilih.';
} elseif (!array_key_exists($kategori, $kategoriList)) {
    $errors[] = 'Kategori pengeluaran tidak valid.';
}

// 3. Jumlah harus angka dan lebih besar dari nol.
if ($jumlahRaw === '') {
    $errors[] = 'Jumlah pengeluaran wajib diisi.';
} elseif (!is_numeric($jumlahRaw)) {
    $errors[] = 'Jumlah pengeluaran harus berupa angka.';
} elseif ((float) $jumlahRaw <= 0) {
    $errors[] = 'Jumlah pengeluaran harus lebih besar dari nol.';
}

// 4. Tanggal harus ada dan valid dengan format YYYY-MM-DD.
if ($tanggal === '') {
    $errors[] = 'Tanggal pengeluaran wajib diisi.';
} else {
    $date = DateTime::createFromFormat('Y-m-d', $tanggal);
    $validDate = $date && $date->format('Y-m-d') === $tanggal;
    if (!$validDate) {
        $errors[] = 'Tanggal pengeluaran tidak valid. Gunakan format YYYY-MM-DD.';
    }
}

// 5. Catatan opsional, batasi panjang agar aman.
if (mb_strlen($catatan) > 500) {
    $errors[] = 'Catatan tambahan maksimal 500 karakter.';
}

// Jika ada kesalahan, kembalikan ke formulir dengan data lama.
if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = [
        'nama_pengeluaran'   => $nama,
        'kategori'           => $kategori,
        'jumlah'             => $jumlahRaw,
        'tanggal_pengeluaran' => $tanggal,
        'catatan'            => $catatan,
    ];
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
        ':nama'       => $nama,
        ':kategori'   => $kategori,
        ':jumlah'     => (float) $jumlahRaw,
        ':tanggal'    => $tanggal,
        ':catatan'    => $catatan === '' ? null : $catatan,
        ':created_at' => date('Y-m-d H:i:s'),
    ]);

    $_SESSION['success'] = [
        'nama_pengeluaran'   => $nama,
        'kategori'           => $kategori,
        'jumlah'             => (float) $jumlahRaw,
        'tanggal_pengeluaran' => $tanggal,
        'catatan'            => $catatan,
    ];
} catch (PDOException $e) {
    $_SESSION['errors'] = ['Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'];
    $_SESSION['old'] = [
        'nama_pengeluaran'   => $nama,
        'kategori'           => $kategori,
        'jumlah'             => $jumlahRaw,
        'tanggal_pengeluaran' => $tanggal,
        'catatan'            => $catatan,
    ];
}

header('Location: index.php');
exit;
