<?php
/**
 * Halaman Ringkasan Pengeluaran.
 *
 * Semua angka dihitung langsung dari database SQLite memakai PDO,
 * sehingga otomatis berubah saat data ditambah, diedit, atau dihapus.
 */
session_start();
require_once __DIR__ . '/config/database.php';

$error = null;
$totalSeluruh = 0.0;
$jumlahTransaksi = 0;
$totalBulanIni = 0.0;
$jumlahBulanIni = 0;
$perKategori = [];
$perBulan = [];
$bulanIni = date('Y-m');

try {
    $pdo = getDatabase();

    // 1. Total seluruh pengeluaran dan jumlah seluruh transaksi.
    $baris = $pdo->query(
        'SELECT COUNT(*) AS jumlah_transaksi, COALESCE(SUM(jumlah), 0) AS total
         FROM table_pengeluaran'
    )->fetch();
    $jumlahTransaksi = (int) $baris['jumlah_transaksi'];
    $totalSeluruh = (float) $baris['total'];

    // 2. Total pengeluaran bulan ini (bulan berjalan, format YYYY-MM).
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS jumlah_transaksi, COALESCE(SUM(jumlah), 0) AS total
         FROM table_pengeluaran
         WHERE substr(tanggal_pengeluaran, 1, 7) = :bulan'
    );
    $stmt->execute([':bulan' => $bulanIni]);
    $barisBulan = $stmt->fetch();
    $jumlahBulanIni = (int) $barisBulan['jumlah_transaksi'];
    $totalBulanIni = (float) $barisBulan['total'];

    // 3. Ringkasan berdasarkan kategori (satu baris per kategori, tidak dobel).
    $perKategori = $pdo->query(
        'SELECT kategori, COUNT(*) AS jumlah_transaksi, SUM(jumlah) AS total
         FROM table_pengeluaran
         GROUP BY kategori
         ORDER BY total DESC, kategori ASC'
    )->fetchAll();

    // 4. Ringkasan per bulan, urut dari bulan terbaru.
    $perBulan = $pdo->query(
        'SELECT substr(tanggal_pengeluaran, 1, 7) AS bulan,
                COUNT(*) AS jumlah_transaksi,
                SUM(jumlah) AS total
         FROM table_pengeluaran
         GROUP BY substr(tanggal_pengeluaran, 1, 7)
         ORDER BY bulan DESC'
    )->fetchAll();
} catch (PDOException $e) {
    $error = 'Ringkasan pengeluaran belum dapat dimuat. Silakan coba lagi.';
    $perKategori = [];
    $perBulan = [];
}

$pageTitle = 'MoneyMate - Ringkasan Pengeluaran';
$activeNav = 'ringkasan';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Ringkasan Pengeluaran</h1>
            <p class="text-muted mb-0">Gambaran total pengeluaranmu berdasarkan data yang tersimpan di database.</p>
        </div>
        <a href="index.php" class="btn btn-primary">+ Tambah Pengeluaran</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger shadow-sm" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($jumlahTransaksi === 0): ?>
        <!-- Tampilan ketika belum ada transaksi -->
        <div class="card form-card border-0 shadow-sm">
            <div class="card-body text-center p-5">
                <div class="empty-icon mx-auto mb-3" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 0h1v15h15v1H0V0zm10 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V4.9l-3.613 4.417a.5.5 0 0 1-.74.037L7.5 6.797l-2.646 3.087a.5.5 0 0 1-.768-.641l3-3.5a.5.5 0 0 1 .74-.038l1.751 1.75L13.293 4H10.5a.5.5 0 0 1-.5-.5z"/>
                    </svg>
                </div>
                <h2 class="h5 fw-bold">Belum ada pengeluaran</h2>
                <p class="text-muted mb-4">Ringkasan akan muncul setelah kamu mencatat pengeluaran pertamamu.</p>
                <a href="index.php" class="btn btn-primary">Catat Pengeluaran Pertama</a>
            </div>
        </div>
    <?php else: ?>

        <!-- Kartu ringkasan utama -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="card summary-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="summary-label">Total Seluruh Pengeluaran</div>
                        <div class="summary-value text-primary"><?= htmlspecialchars(formatRupiah($totalSeluruh), ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="small text-muted">Dari semua transaksi yang tercatat.</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card summary-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="summary-label">Jumlah Seluruh Transaksi</div>
                        <div class="summary-value"><?= $jumlahTransaksi ?> <span class="fs-6 fw-normal text-muted">transaksi</span></div>
                        <div class="small text-muted">Banyaknya pengeluaran di database.</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card summary-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="summary-label">Total Pengeluaran <?= htmlspecialchars(formatBulan($bulanIni), ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="summary-value text-primary"><?= htmlspecialchars(formatRupiah($totalBulanIni), ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="small text-muted"><?= $jumlahBulanIni ?> transaksi di bulan ini.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Ringkasan per kategori -->
            <div class="col-12 col-lg-6">
                <div class="card form-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Ringkasan per Kategori</h2>
                        <?php foreach ($perKategori as $kategori): ?>
                            <?php
                            $subtotal = (float) $kategori['total'];
                            $persen = $totalSeluruh > 0 ? ($subtotal / $totalSeluruh) * 100 : 0;
                            ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <div>
                                        <span class="badge kategori-badge"><?= htmlspecialchars($kategori['kategori'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="small text-muted ms-1"><?= (int) $kategori['jumlah_transaksi'] ?> transaksi</span>
                                    </div>
                                    <span class="fw-semibold text-nowrap"><?= htmlspecialchars(formatRupiah($subtotal), ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <div class="progress kategori-progress" role="progressbar"
                                     aria-label="Porsi <?= htmlspecialchars($kategori['kategori'], ENT_QUOTES, 'UTF-8') ?>"
                                     aria-valuenow="<?= round($persen, 1) ?>" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar" style="width: <?= round($persen, 1) ?>%"></div>
                                </div>
                                <div class="small text-muted mt-1"><?= number_format($persen, 1, ',', '.') ?>% dari total pengeluaran</div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Ringkasan per bulan -->
            <div class="col-12 col-lg-6">
                <div class="card form-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Ringkasan per Bulan</h2>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 riwayat-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Bulan</th>
                                        <th scope="col" class="text-end">Transaksi</th>
                                        <th scope="col" class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($perBulan as $bulan): ?>
                                        <tr>
                                            <td class="fw-semibold text-nowrap"><?= htmlspecialchars(formatBulan($bulan['bulan']), ENT_QUOTES, 'UTF-8') ?></td>
                                            <td class="text-end"><?= (int) $bulan['jumlah_transaksi'] ?></td>
                                            <td class="text-end text-nowrap fw-semibold"><?= htmlspecialchars(formatRupiah((float) $bulan['total']), ENT_QUOTES, 'UTF-8') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
