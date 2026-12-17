<?php
/**
 * Proses edit pengeluaran.
 *
 * Hanya menerima metode POST. Data diperbarui dengan prepared statement
 * dan validasi server yang sama dengan simpan.php (validasiPengeluaran()).
 */
session_start();
require_once __DIR__ . '/config/database.php';

// Tolak akses selain POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: riwayat.php');
    exit;
}

// Validasi id: harus angka bulat positif.
$idRaw = trim((string) ($_POST['id'] ?? ''));
$id = filter_var($idRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false) {
    $_SESSION['error_update'] = 'Data pengeluaran tidak ditemukan.';
    header('Location: riwayat.php');
    exit;
}

// Validasi seluruh input di server (termasuk jumlah minimal Rp1.000).
$hasil = validasiPengeluaran($_POST);
$data = $hasil['data'];
$errors = $hasil['errors'];

try {
    $pdo = getDatabase();

    // Pastikan transaksi yang akan diubah memang ada.
    $cek = $pdo->prepare('SELECT id FROM table_pengeluaran WHERE id = :id');
    $cek->execute([':id' => $id]);
    if (!$cek->fetch()) {
        $_SESSION['error_update'] = 'Data pengeluaran tidak ditemukan.';
        header('Location: riwayat.php');
        exit;
    }

    // Jika ada kesalahan validasi, kembalikan ke form edit dengan isian tadi.
    if ($errors) {
        $_SESSION['edit_errors'] = $errors;
        $_SESSION['edit_old'] = $data;
        header('Location: edit.php?id=' . $id);
        exit;
    }

    // Perbarui hanya baris dengan id ini. Tidak membuat transaksi baru.
    $stmt = $pdo->prepare(
        'UPDATE table_pengeluaran
         SET nama_pengeluaran = :nama,
             kategori = :kategori,
             jumlah = :jumlah,
             tanggal_pengeluaran = :tanggal,
             catatan = :catatan
         WHERE id = :id'
    );
    $stmt->execute([
        ':nama'     => $data['nama_pengeluaran'],
        ':kategori' => $data['kategori'],
        ':jumlah'   => (float) $data['jumlah'],
        ':tanggal'  => $data['tanggal_pengeluaran'],
        ':catatan'  => $data['catatan'] === '' ? null : $data['catatan'],
        ':id'       => $id,
    ]);

    $_SESSION['success_update'] = 'Pengeluaran "' . $data['nama_pengeluaran'] . '" berhasil diperbarui.';
} catch (PDOException $e) {
    $_SESSION['error_update'] = 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.';
}

header('Location: riwayat.php');
exit;
