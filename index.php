<?php
require 'koneksi.php';

// Statistik langsung dari database
$s = $conn->query("SELECT COUNT(*) AS total,
                          SUM(" . SQL_BERTITIK . ") AS bertitik,
                          COUNT(DISTINCT NULLIF(jenis, '')) AS njenis
                   FROM rambu")->fetch_assoc();
$total    = (int)$s['total'];
$bertitik = (int)$s['bertitik'];
$tanpa    = $total - $bertitik;
$njenis   = (int)$s['njenis'];

// Jumlah rambu per jenis (untuk baris kartu)
$per_jenis = $conn->query("SELECT jenis, COUNT(*) AS n FROM rambu
                           WHERE jenis IS NOT NULL AND jenis <> ''
                           GROUP BY jenis ORDER BY n DESC, jenis")->fetch_all(MYSQLI_ASSOC);

$judul   = 'Beranda';
$halaman = 'beranda';
include 'includes/header.php';
?>

<header class="hero">
    <span class="titik t1"></span><span class="titik t2"></span><span class="titik t3"></span>
    <span class="titik t4"></span><span class="titik t5"></span>
    <div class="container">
        <h1>Rambu pemberhentian transportasi umum Kota Bandung</h1>
        <p class="hero-teks">
            Telusuri lokasi rambu di peta, lihat sebarannya menurut jenis,
            dan kelola datanya dalam satu tempat.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="peta.php" class="btn btn-merah btn-lg">Buka peta</a>
            <a href="tabel.php" class="btn btn-abu btn-lg">Lihat tabel data</a>
        </div>
    </div>
</header>

<section class="container bagian">
    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="kartu stat"><div class="angka"><?= $total ?></div><div class="ket">Total data rambu</div></div></div>
        <div class="col-6 col-lg-3"><div class="kartu stat"><div class="angka"><?= $bertitik ?></div><div class="ket">Tampil di peta</div></div></div>
        <div class="col-6 col-lg-3"><div class="kartu stat"><div class="angka"><?= $tanpa ?></div><div class="ket">Tanpa koordinat</div></div></div>
        <div class="col-6 col-lg-3"><div class="kartu stat"><div class="angka"><?= $njenis ?></div><div class="ket">Jenis rambu</div></div></div>
    </div>
</section>

<?php if ($per_jenis): ?>
<section class="bagian">
    <div class="container">
        <h2>Jenis rambu</h2>
        <p class="catatan">Pilih satu jenis untuk melihat sebarannya di peta.</p>
    </div>
    <div class="container">
        <div class="baris-poster">
            <?php foreach ($per_jenis as $j): ?>
                <a class="poster" href="peta.php?jenis=<?= urlencode($j['jenis']) ?>">
                    <span class="poster-angka"><?= (int)$j['n'] ?></span>
                    <span class="poster-nama"><?= h($j['jenis']) ?></span>
                    <span class="poster-bar"><i style="width: <?= max(3, round($j['n'] / max($total, 1) * 100)) ?>%"></i></span>
                    <span class="poster-ket"><?= round($j['n'] / max($total, 1) * 100) ?>% dari seluruh data</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="container bagian">
    <h2>Cara kerja</h2>
    <div class="row g-3 mt-1">
        <div class="col-md-4"><div class="kartu p-4 h-100">
            <h3>MySQL</h3>
            <p>Menyimpan <?= $total ?> data rambu beserta kolom <code>geom</code> bertipe POINT.</p>
        </div></div>
        <div class="col-md-4"><div class="kartu p-4 h-100">
            <h3>GeoServer WMS</h3>
            <p>Menerbitkan layer <code><?= h(WMS_LAYER) ?></code> sebagai layanan WMS yang menggambar simbol rambu pada peta.</p>
        </div></div>
        <div class="col-md-4"><div class="kartu p-4 h-100">
            <h3>PHP dan Leaflet</h3>
            <p>PHP membaca MySQL, Leaflet menampilkan peta dan popup, sedangkan Bootstrap mengatur tampilan.</p>
        </div></div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
