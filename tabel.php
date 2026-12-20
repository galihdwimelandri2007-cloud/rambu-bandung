<?php
require 'koneksi.php';

$res = $conn->query("SELECT id, jenis, ruas_jalan, lokasi, x, y, sumber, tahun,
                            (" . SQL_BERTITIK . ") AS di_peta
                     FROM rambu ORDER BY id");
$baris = $res->fetch_all(MYSQLI_ASSOC);

$daftar_jenis = array_values(array_unique(array_filter(array_column($baris, 'jenis'), 'strlen')));
sort($daftar_jenis, SORT_NATURAL | SORT_FLAG_CASE);

// Pesan setelah tambah, edit, atau hapus
$pesan_teks = [
    'tambah'   => ['success', 'Data berhasil ditambahkan.'],
    'edit'     => ['success', 'Data berhasil diperbarui.'],
    'hapus'    => ['success', 'Data berhasil dihapus.'],
    'tidakada' => ['warning', 'Data tidak ditemukan.'],
];
$pesan = $pesan_teks[$_GET['pesan'] ?? ''] ?? null;

$judul      = 'Tabel data';
$halaman    = 'tabel';
$js_halaman = 'assets/tabel.js';
include 'includes/header.php';
?>

<div class="container halaman-isi">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h1 class="judul-halaman mb-1">Tabel data rambu</h1>
            <div class="catatan">Menampilkan <b id="jumlah"><?= count($baris) ?></b> dari <?= count($baris) ?> data</div>
        </div>
        <a href="tambah.php" class="btn btn-merah">Tambah data</a>
    </div>

    <?php if ($pesan): ?>
        <div class="alert alert-<?= $pesan[0] ?> alert-dismissible fade show" role="alert">
            <?= h($pesan[1]) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <div class="row g-2 mb-3">
        <div class="col-md-8"><input id="cari" class="form-control" type="search" placeholder="Cari jenis, ruas jalan, lokasi, sumber..." aria-label="Cari data"></div>
        <div class="col-md-4">
            <select id="jenis" class="form-select" aria-label="Filter jenis rambu">
                <option value="">Semua jenis</option>
                <?php foreach ($daftar_jenis as $j): ?><option value="<?= h($j) ?>"><?= h($j) ?></option><?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="tabel-gulir">
        <table class="table table-hover align-middle mb-0" id="tbl">
            <thead>
                <tr>
                    <th>No</th><th>Jenis</th><th>Ruas jalan</th><th>Lokasi</th>
                    <th>Longitude</th><th>Latitude</th><th>Sumber</th><th>Tahun</th><th>Peta</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; foreach ($baris as $r): $ada = (int)$r['di_peta'] === 1; ?>
                <tr data-jenis="<?= h($r['jenis']) ?>"
                    data-cari="<?= h($r['jenis'] . ' ' . $r['ruas_jalan'] . ' ' . $r['lokasi'] . ' ' . $r['sumber']) ?>">
                    <td><?= $no++ ?></td>
                    <td class="fw-semibold"><?= h($r['jenis']) ?></td>
                    <td><?= h($r['ruas_jalan']) ?></td>
                    <td class="sel-lokasi"><?= h($r['lokasi']) ?></td>
                    <td class="num"><?= $ada ? h($r['x']) : '-' ?></td>
                    <td class="num"><?= $ada ? h($r['y']) : '-' ?></td>
                    <td><?= h($r['sumber']) ?></td>
                    <td><?= h($r['tahun']) ?></td>
                    <td>
                        <?php if ($ada): ?>
                            <a class="badge lencana-ada" href="peta.php?id=<?= (int)$r['id'] ?>">Lihat di peta</a>
                        <?php else: ?>
                            <span class="badge lencana-tanpa">Tanpa koordinat</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-outline-light btn-sm" href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a>
                        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalHapus"
                                data-id="<?= (int)$r['id'] ?>"
                                data-nama="<?= h(trim($r['jenis'] . ' - ' . $r['ruas_jalan'], ' -')) ?>">Hapus</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div id="kosong" class="p-4 text-center catatan" hidden>Tidak ada data yang cocok dengan pencarian.</div>
    </div>
</div>

<!-- Konfirmasi hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="hapus.php">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="judulHapus">Hapus data ini?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1">Data berikut akan dihapus permanen dari database:</p>
                <p class="fw-semibold mb-0" id="namaHapus"></p>
                <input type="hidden" name="id" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-merah">Hapus data</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
