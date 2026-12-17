<?php
/**
 * Halaman Riwayat Pengeluaran.
 *
 * Menampilkan semua pengeluaran dari database SQLite, diurutkan dari
 * tanggal terbaru. Setiap data memiliki tombol edit (edit.php) dan
 * tombol hapus (POST ke hapus.php).
 */
session_start();
require_once __DIR__ . '/config/database.php';

// Ambil pesan sekali pakai dari sesi lalu hapus.
$success = $_SESSION['success_hapus'] ?? null;
$error   = $_SESSION['error_hapus'] ?? null;
$successUpdate = $_SESSION['success_update'] ?? null;
$errorUpdate   = $_SESSION['error_update'] ?? null;
unset(
    $_SESSION['success_hapus'],
    $_SESSION['error_hapus'],
    $_SESSION['success_update'],
    $_SESSION['error_update']
);

// Ambil data dari database, urut tanggal terbaru lalu data terbaru.
try {
    $pdo = getDatabase();
    $stmt = $pdo->query(
        'SELECT id, nama_pengeluaran, kategori, jumlah, tanggal_pengeluaran, catatan
         FROM table_pengeluaran
         ORDER BY tanggal_pengeluaran DESC, id DESC'
    );
    $daftar = $stmt->fetchAll();
} catch (PDOException $e) {
    $daftar = [];
    $error = 'Data riwayat belum dapat dimuat. Silakan coba lagi.';
}

$jumlahData = count($daftar);
$totalNominal = 0.0;
foreach ($daftar as $item) {
    $totalNominal += (float) $item['jumlah'];
}

$pageTitle = 'MoneyMate - Riwayat Pengeluaran';
$activeNav = 'riwayat';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Riwayat Pengeluaran</h1>
            <p class="text-muted mb-0">Daftar pengeluaran yang sudah tercatat, diurutkan dari tanggal terbaru.</p>
        </div>
        <a href="index.php" class="btn btn-primary">+ Tambah Pengeluaran</a>
    </div>

    <?php if ($successUpdate): ?>
        <div class="alert alert-success shadow-sm" role="alert">
            <span aria-hidden="true">&#10004;</span>
            <?= htmlspecialchars($successUpdate, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success shadow-sm" role="alert">
            <span aria-hidden="true">&#10004;</span>
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($errorUpdate): ?>
        <div class="alert alert-danger shadow-sm" role="alert">
            <?= htmlspecialchars($errorUpdate, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger shadow-sm" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($jumlahData === 0): ?>
        <!-- Tampilan ketika belum ada data -->
        <div class="card form-card border-0 shadow-sm">
            <div class="card-body text-center p-5">
                <div class="empty-icon mx-auto mb-3" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718H4zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.051zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73l.348.087z"/>
                    </svg>
                </div>
                <h2 class="h5 fw-bold">Belum ada pengeluaran</h2>
                <p class="text-muted mb-4">Riwayat masih kosong. Mulai catat pengeluaran pertamamu sekarang.</p>
                <a href="index.php" class="btn btn-primary">Catat Pengeluaran Pertama</a>
            </div>
        </div>
    <?php else: ?>
        <div class="card form-card border-0 shadow-sm mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between gap-2 py-3">
                <span class="text-muted small">Jumlah data: <strong class="text-dark"><?= $jumlahData ?></strong></span>
                <span class="text-muted small">Total pengeluaran: <strong class="text-dark"><?= htmlspecialchars(formatRupiah($totalNominal), ENT_QUOTES, 'UTF-8') ?></strong></span>
            </div>
        </div>

        <!-- Tampilan tabel untuk layar sedang dan besar -->
        <div class="card form-card border-0 shadow-sm d-none d-md-block">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 riwayat-table">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Nama Pengeluaran</th>
                            <th scope="col">Kategori</th>
                            <th scope="col" class="text-end">Jumlah</th>
                            <th scope="col">Catatan</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftar as $item): ?>
                            <tr>
                                <td class="text-nowrap"><?= htmlspecialchars(formatTanggal($item['tanggal_pengeluaran']), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($item['nama_pengeluaran'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="badge kategori-badge"><?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="text-end text-nowrap fw-semibold"><?= htmlspecialchars(formatRupiah((float) $item['jumlah']), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="catatan-col">
                                    <?php if ($item['catatan'] !== null && $item['catatan'] !== ''): ?>
                                        <?= htmlspecialchars($item['catatan'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="edit.php?id=<?= (int) $item['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form action="hapus.php" method="post" class="form-hapus d-inline"
                                              data-nama="<?= htmlspecialchars($item['nama_pengeluaran'], ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tampilan kartu untuk layar kecil (smartphone) -->
        <div class="d-md-none">
            <?php foreach ($daftar as $item): ?>
                <div class="card form-card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h2 class="h6 fw-bold mb-0"><?= htmlspecialchars($item['nama_pengeluaran'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <span class="fw-bold text-primary text-nowrap"><?= htmlspecialchars(formatRupiah((float) $item['jumlah']), ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="small text-muted mb-2">
                            <span class="badge kategori-badge"><?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="ms-1"><?= htmlspecialchars(formatTanggal($item['tanggal_pengeluaran']), ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <?php if ($item['catatan'] !== null && $item['catatan'] !== ''): ?>
                            <p class="small mb-3"><?= htmlspecialchars($item['catatan'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                        <div class="d-flex gap-2">
                            <a href="edit.php?id=<?= (int) $item['id'] ?>" class="btn btn-sm btn-outline-primary flex-fill">Edit</a>
                            <form action="hapus.php" method="post" class="form-hapus flex-fill"
                                  data-nama="<?= htmlspecialchars($item['nama_pengeluaran'], ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
