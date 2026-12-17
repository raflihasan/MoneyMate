<?php
/**
 * Proses hapus pengeluaran.
 *
 * Hanya menerima metode POST. Data yang dihapus hanya baris dengan id
 * yang dikirim. Setelah selesai, pengguna dikembalikan ke riwayat.php.
 */
session_start();
require_once __DIR__ . '/config/database.php';

// Tolak akses selain POST (misalnya membuka hapus.php?id=1 lewat alamat).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: riwayat.php');
    exit;
}

// Validasi id: harus angka bulat positif.
$idRaw = trim((string) ($_POST['id'] ?? ''));
$id = filter_var($idRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false) {
    $_SESSION['error_hapus'] = 'Data pengeluaran tidak valid untuk dihapus.';
    header('Location: riwayat.php');
    exit;
}

try {
    $pdo = getDatabase();

    // Ambil nama dulu agar notifikasi lebih jelas.
    $cek = $pdo->prepare('SELECT nama_pengeluaran FROM table_pengeluaran WHERE id = :id');
    $cek->execute([':id' => $id]);
    $data = $cek->fetch();

    if (!$data) {
        $_SESSION['error_hapus'] = 'Data pengeluaran tidak ditemukan.';
    } else {
        // Prepared statement: hanya baris dengan id ini yang terhapus.
        $stmt = $pdo->prepare('DELETE FROM table_pengeluaran WHERE id = :id');
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['success_hapus'] = 'Pengeluaran "' . $data['nama_pengeluaran'] . '" berhasil dihapus.';
        } else {
            $_SESSION['error_hapus'] = 'Data pengeluaran gagal dihapus.';
        }
    }
} catch (PDOException $e) {
    $_SESSION['error_hapus'] = 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.';
}

header('Location: riwayat.php');
exit;
