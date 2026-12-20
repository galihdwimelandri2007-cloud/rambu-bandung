<?php
require 'koneksi.php';

// Rambu yang punya titik: dikirim ke JavaScript sebagai area klik popup
$res = $conn->query("SELECT id, jenis, ruas_jalan, lokasi, sumber, tahun, update_, x, y
                     FROM rambu WHERE " . SQL_BERTITIK . " ORDER BY id");
$titik = [];
while ($r = $res->fetch_assoc()) {
    $titik[] = [
        'id'         => (int)$r['id'],
        'jenis'      => $r['jenis'],
        'ruas_jalan' => $r['ruas_jalan'],
        'lokasi'     => $r['lokasi'],
        'sumber'     => $r['sumber'],
        'tahun'      => $r['tahun'],
        'update_'    => $r['update_'],
        'x'          => (float)$r['x'],
        'y'          => (float)$r['y'],
    ];
}

$daftar_jenis = array_values(array_unique(array_filter(array_column($titik, 'jenis'), 'strlen')));
sort($daftar_jenis, SORT_NATURAL | SORT_FLAG_CASE);

$judul        = 'Peta';
$halaman      = 'peta';
$pakai_peta   = true;
$tanpa_footer = true;
$js_halaman   = 'assets/peta.js';
$app_js = [
    'wmsUrl'      => WMS_URL,
    'layer'       => WMS_LAYER,
    'wfsProxy'    => 'wfs.php',
    'data'        => $titik,
    'jenis'       => $daftar_jenis,
    'jenisAwal'   => $_GET['jenis'] ?? '',
    'fokus'       => (int)($_GET['id'] ?? 0),
];
include 'includes/header.php';
?>

<main class="peta-wrap">
    <aside class="panel">
        <h1 class="panel-judul">Sebaran rambu</h1>

        <div class="angka-baris">
            <div><b id="n-tampil"><?= count($titik) ?></b><span>tampil di peta</span></div>
            <div><b><?= count($daftar_jenis) ?></b><span>jenis rambu</span></div>
        </div>

        <label class="form-label mt-3" for="cari">Cari jalan atau lokasi</label>
        <input id="cari" class="form-control form-control-sm" type="search" placeholder="Contoh: nama jalan">

        <label class="form-label mt-2" for="jenis">Jenis rambu</label>
        <select id="jenis" class="form-select form-select-sm">
            <option value="">Semua jenis</option>
            <?php foreach ($daftar_jenis as $j): ?>
                <option value="<?= h($j) ?>"><?= h($j) ?></option>
            <?php endforeach; ?>
        </select>

        <button id="atur-ulang" class="btn btn-outline-light btn-sm mt-3 w-100" type="button">Atur ulang tampilan</button>

        <div id="kosong" class="catatan mt-2" hidden>Tidak ada titik yang cocok dengan pencarian.</div>
        <div id="gagal-wms" class="alert alert-warning py-2 px-3 mt-3 mb-0 small" hidden>
            Layer WMS tidak dapat dimuat. Periksa apakah GeoServer berjalan. Sementara itu titik ditampilkan dari data MySQL.
        </div>
        <div id="gagal-wfs" class="alert alert-warning py-2 px-3 mt-3 mb-0 small" hidden>
            Layer WFS tidak dapat dimuat. Periksa apakah GeoServer berjalan dan layer <code><?= h(WMS_LAYER) ?></code> mengaktifkan layanan WFS.
        </div>

        <hr class="garis">
        <div class="legenda">
            <div><span class="lg lg-titik"></span> Satu rambu, layer WMS (klik titik untuk melihat detail)</div>
            <div><span class="lg lg-wfs"></span> Satu rambu, layer WFS (opsional, aktifkan lewat ikon layer di peta)</div>
        </div>
    </aside>

    <div id="map"></div>
</main>

<?php include 'includes/footer.php'; ?>
