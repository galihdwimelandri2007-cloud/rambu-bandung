<?php
/*
 * Header + navbar yang sama untuk semua halaman.
 * Variabel dari halaman: $judul, $halaman ('beranda' | 'peta' | 'tabel'), $pakai_peta (true/false)
 */
$pakai_peta = $pakai_peta ?? false;
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($judul) ?> | Rambu Bandung</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 10'%3E%3Ccircle cx='5' cy='5' r='4' fill='%23E50914'/%3E%3C/svg%3E">

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<?php if ($pakai_peta): ?>
    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<?php endif; ?>

    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="halaman-<?= h($halaman) ?>">

<nav class="navbar navbar-expand-lg fixed-top bar">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand merek" href="index.php">Rambu Bandung</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link<?= $halaman === 'beranda' ? ' active' : '' ?>" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link<?= $halaman === 'peta' ? ' active' : '' ?>" href="peta.php">Peta</a></li>
                <li class="nav-item"><a class="nav-link<?= $halaman === 'tabel' ? ' active' : '' ?>" href="tabel.php">Tabel data</a></li>
            </ul>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a class="btn btn-merah btn-sm" href="tambah.php">Tambah data</a>
                <button type="button" class="btn btn-tentang btn-sm" data-bs-toggle="modal" data-bs-target="#modalTentang">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-info-circle" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                </svg>
                <span>Tentang</span>
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- Tentang praktikum -->
<div class="modal fade modal-tentang" id="modalTentang" tabindex="-1" aria-labelledby="judulTentang" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="judulTentang">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16"/>
                        <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                    </svg>
                    <span>Tentang Praktikum</span>
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <dl class="info-daftar">
                    <div class="info-item">
                        <dt>Nama Praktikum</dt>
                        <dd>Praktikum Pemrograman Geospasial: Web (SVIG223324)</dd>
                    </div>
                    <div class="info-item">
                        <dt>Nama</dt>
                        <dd>Galih Dwi Melandri</dd>
                    </div>
                    <div class="info-item">
                        <dt>NIM</dt>
                        <dd>25/562161/SV/26749</dd>
                    </div>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-merah" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
