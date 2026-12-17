<?php
/**
 * Header tampilan MoneyMate.
 *
 * Variabel opsional: $pageTitle, $activeNav ('tambah' | 'riwayat' | 'ringkasan')
 */
$pageTitle = $pageTitle ?? 'MoneyMate - Catat Pengeluaran';
$activeNav = $activeNav ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="app-header shadow-sm">
    <nav class="navbar navbar-expand-lg bg-white">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <span class="brand-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718H4zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.051zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73l.348.087z"/>
                    </svg>
                </span>
                <span>Money<span class="text-primary">Mate</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama"
                    aria-controls="navUtama" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navUtama">
                <ul class="navbar-nav ms-auto gap-lg-2 pt-2 pt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $activeNav === 'tambah' ? 'active fw-semibold' : '' ?>"
                           <?= $activeNav === 'tambah' ? 'aria-current="page"' : '' ?> href="index.php">
                            Tambah Pengeluaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeNav === 'riwayat' ? 'active fw-semibold' : '' ?>"
                           <?= $activeNav === 'riwayat' ? 'aria-current="page"' : '' ?> href="riwayat.php">
                            Riwayat Pengeluaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeNav === 'ringkasan' ? 'active fw-semibold' : '' ?>"
                           <?= $activeNav === 'ringkasan' ? 'aria-current="page"' : '' ?> href="ringkasan.php">
                            Ringkasan Pengeluaran
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main class="py-4 py-md-5">
