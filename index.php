<?php
/**
 * Halaman utama MoneyMate.
 *
 * Menampilkan formulir pencatatan pengeluaran, pesan kesalahan validasi,
 * dan konfirmasi data yang baru saja disimpan.
 */
session_start();
require_once __DIR__ . '/config/database.php';

$kategoriList = kategoriPengeluaran();

// Ambil pesan sekali pakai dari sesi lalu hapus.
$errors  = $_SESSION['errors'] ?? [];
$old     = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? null;
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['success']);

// Nilai bawaan formulir.
$form = [
    'nama_pengeluaran'  => $old['nama_pengeluaran'] ?? '',
    'kategori'          => $old['kategori'] ?? '',
    'jumlah'            => $old['jumlah'] ?? '',
    'tanggal_pengeluaran' => $old['tanggal_pengeluaran'] ?? date('Y-m-d'),
    'catatan'           => $old['catatan'] ?? '',
];

$pageTitle = 'MoneyMate - Catat Pengeluaran';
$activeNav = 'tambah';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">

            <div class="text-center mb-4">
                <h1 class="h3 fw-bold mb-2">Catat Pengeluaran</h1>
                <p class="text-muted mb-0">Catat pengeluaran harianmu agar keuangan tetap terdokumentasi.</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success shadow-sm" role="alert">
                    <h2 class="h6 fw-bold mb-2">
                        <span aria-hidden="true">&#10004;</span> Pengeluaran berhasil dicatat!
                    </h2>
                    <p class="mb-2 small">Berikut data yang baru saja disimpan:</p>
                    <ul class="list-unstyled small mb-0">
                        <li><strong>Nama:</strong> <?= htmlspecialchars($success['nama_pengeluaran'], ENT_QUOTES, 'UTF-8') ?></li>
                        <li><strong>Kategori:</strong> <?= htmlspecialchars($success['kategori'], ENT_QUOTES, 'UTF-8') ?></li>
                        <li><strong>Jumlah:</strong> <?= htmlspecialchars(formatRupiah((float) $success['jumlah']), ENT_QUOTES, 'UTF-8') ?></li>
                        <li><strong>Tanggal:</strong> <?= htmlspecialchars(formatTanggal($success['tanggal_pengeluaran']), ENT_QUOTES, 'UTF-8') ?></li>
                        <?php if ($success['catatan'] !== ''): ?>
                            <li><strong>Catatan:</strong> <?= htmlspecialchars($success['catatan'], ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endif; ?>
                    </ul>
                    <a href="riwayat.php" class="btn btn-sm btn-outline-success mt-3">Lihat Riwayat Pengeluaran</a>
                </div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="alert alert-danger shadow-sm" role="alert">
                    <p class="fw-bold mb-2">Data belum dapat disimpan:</p>
                    <ul class="mb-0 small">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card form-card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <form action="simpan.php" method="post" novalidate id="formPengeluaran">

                        <div class="mb-3">
                            <label for="nama_pengeluaran" class="form-label">Nama Pengeluaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_pengeluaran" name="nama_pengeluaran"
                                   placeholder="Contoh: Makan siang di kantin"
                                   value="<?= htmlspecialchars($form['nama_pengeluaran'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori Pengeluaran <span class="text-danger">*</span></label>
                            <select class="form-select" id="kategori" name="kategori">
                                <option value="" disabled <?= $form['kategori'] === '' ? 'selected' : '' ?>>-- Pilih kategori --</option>
                                <?php foreach ($kategoriList as $nilai): ?>
                                    <option value="<?= htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= $form['kategori'] === $nilai ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah Pengeluaran (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="jumlah" name="jumlah"
                                       placeholder="Contoh: 25000" min="1000" step="any"
                                       value="<?= htmlspecialchars($form['jumlah'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="form-text">Jumlah pengeluaran minimal Rp1.000.</div>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_pengeluaran" class="form-label">Tanggal Pengeluaran <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_pengeluaran" name="tanggal_pengeluaran"
                                   value="<?= htmlspecialchars($form['tanggal_pengeluaran'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>

                        <div class="mb-4">
                            <label for="catatan" class="form-label">Catatan Tambahan <span class="text-muted small">(opsional)</span></label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3"
                                      placeholder="Contoh: Makan bersama teman"><?= htmlspecialchars($form['catatan'], ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            Simpan Pengeluaran
                        </button>
                        <p class="text-muted small text-center mt-3 mb-0">
                            Kolom bertanda <span class="text-danger">*</span> wajib diisi.
                        </p>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
