<?php
/**
 * Halaman Edit Pengeluaran.
 *
 * Menampilkan formulir edit yang sudah terisi data lama dari database.
 * Perubahan dikirim lewat POST ke update.php.
 */
session_start();
require_once __DIR__ . '/config/database.php';

$kategoriList = kategoriPengeluaran();

// Ambil pesan sekali pakai dari sesi lalu hapus.
$errors = $_SESSION['edit_errors'] ?? [];
$old    = $_SESSION['edit_old'] ?? [];
unset($_SESSION['edit_errors'], $_SESSION['edit_old']);

// Validasi id dari alamat: harus angka bulat positif.
$idRaw = trim((string) ($_GET['id'] ?? ''));
$id = filter_var($idRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$data = null;
$errorData = null;

if ($id === false) {
    $errorData = 'Data pengeluaran tidak ditemukan.';
} else {
    try {
        $pdo = getDatabase();
        $stmt = $pdo->prepare(
            'SELECT id, nama_pengeluaran, kategori, jumlah, tanggal_pengeluaran, catatan
             FROM table_pengeluaran
             WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();

        if (!$data) {
            $errorData = 'Data pengeluaran tidak ditemukan.';
        }
    } catch (PDOException $e) {
        $errorData = 'Data pengeluaran belum dapat dimuat. Silakan coba lagi.';
    }
}

// Isian formulir: dahulu pakai data lama yang gagal disimpan, jika tidak ada pakai data database.
if ($data) {
    $form = [
        'nama_pengeluaran'    => $old['nama_pengeluaran'] ?? $data['nama_pengeluaran'],
        'kategori'            => $old['kategori'] ?? $data['kategori'],
        'jumlah'              => $old['jumlah'] ?? (string) (0 + $data['jumlah']),
        'tanggal_pengeluaran' => $old['tanggal_pengeluaran'] ?? $data['tanggal_pengeluaran'],
        'catatan'             => $old['catatan'] ?? ($data['catatan'] ?? ''),
    ];
}

$pageTitle = 'MoneyMate - Edit Pengeluaran';
$activeNav = 'riwayat';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Edit Pengeluaran</h1>
                    <p class="text-muted mb-0">Ubah data pengeluaran yang dipilih, lalu simpan perubahannya.</p>
                </div>
                <a href="riwayat.php" class="btn btn-outline-primary">&larr; Kembali ke Riwayat</a>
            </div>

            <?php if ($errorData !== null): ?>
                <div class="alert alert-danger shadow-sm" role="alert">
                    <?= htmlspecialchars($errorData, ENT_QUOTES, 'UTF-8') ?>
                </div>
                <a href="riwayat.php" class="btn btn-primary">Lihat Riwayat Pengeluaran</a>
            <?php else: ?>

                <?php if ($errors): ?>
                    <div class="alert alert-danger shadow-sm" role="alert">
                        <p class="fw-bold mb-2">Perubahan belum dapat disimpan:</p>
                        <ul class="mb-0 small">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="card form-card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <form action="update.php" method="post" novalidate id="formEditPengeluaran">
                            <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">

                            <div class="mb-3">
                                <label for="nama_pengeluaran" class="form-label">Nama Pengeluaran <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_pengeluaran" name="nama_pengeluaran"
                                       placeholder="Contoh: Makan siang di kantin"
                                       value="<?= htmlspecialchars((string) $form['nama_pengeluaran'], ENT_QUOTES, 'UTF-8') ?>">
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
                                           value="<?= htmlspecialchars((string) $form['jumlah'], ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                                <div class="form-text">Jumlah pengeluaran minimal Rp1.000.</div>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_pengeluaran" class="form-label">Tanggal Pengeluaran <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_pengeluaran" name="tanggal_pengeluaran"
                                       value="<?= htmlspecialchars((string) $form['tanggal_pengeluaran'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="mb-4">
                                <label for="catatan" class="form-label">Catatan Tambahan <span class="text-muted small">(opsional)</span></label>
                                <textarea class="form-control" id="catatan" name="catatan" rows="3"
                                          placeholder="Contoh: Makan bersama teman"><?= htmlspecialchars((string) $form['catatan'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                    Simpan Perubahan
                                </button>
                                <a href="riwayat.php" class="btn btn-outline-secondary btn-lg">Batal</a>
                            </div>
                            <p class="text-muted small text-center mt-3 mb-0">
                                Kolom bertanda <span class="text-danger">*</span> wajib diisi.
                            </p>
                        </form>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
