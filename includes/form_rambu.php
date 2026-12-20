<?php
/*
 * Form yang dipakai bersama oleh tambah.php dan edit.php.
 * Variabel dari halaman: $nilai (isi field), $galat (daftar pesan galat),
 *                        $judul_form, $teks_tombol, $id (hanya saat edit)
 */
$info = info_kolom($conn);
$daftar_jenis = $conn->query("SELECT DISTINCT jenis FROM rambu WHERE jenis IS NOT NULL AND jenis <> '' ORDER BY jenis")
                     ->fetch_all(MYSQLI_ASSOC);

// Koordinat 0,0 ditampilkan kosong di form
$x_tampil = $nilai['x'] ?? '';
$y_tampil = $nilai['y'] ?? '';
if (is_numeric($x_tampil) && is_numeric($y_tampil) && (float)$x_tampil == 0 && (float)$y_tampil == 0) {
    $x_tampil = '';
    $y_tampil = '';
}

// Mencetak satu kolom input sesuai tipe kolom di database
$kolom_input = function ($nama, $kelas) use ($info, $nilai) {
    $label = medan_form()[$nama];
    $k = $info[$nama] ?? ['Type' => 'varchar(255)', 'Null' => 'YES', 'Default' => null, 'Extra' => ''];
    $tipe  = tipe_input($k);
    $wajib = ($nama === 'jenis') || kolom_wajib($k);
    $maks  = preg_match('/char\((\d+)\)/i', $k['Type'], $m) ? ' maxlength="' . $m[1] . '"' : '';
    $nilai_kolom = $nilai[$nama] ?? '';
    if ($nilai_kolom === '0000-00-00') $nilai_kolom = '';
    ?>
    <div class="<?= $kelas ?>">
        <label class="form-label" for="<?= $nama ?>"><?= h($label) ?></label>
        <input class="form-control" id="<?= $nama ?>" name="<?= $nama ?>" type="<?= $tipe ?>"
               <?= $tipe === 'number' ? 'step="any"' : '' ?> <?= $maks ?>
               <?= $wajib ? 'required' : '' ?> <?= $nama === 'jenis' ? 'list="daftar-jenis"' : '' ?>
               value="<?= h($nilai_kolom) ?>">
    </div>
    <?php
};
?>
<div class="container halaman-isi">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">

            <h1 class="judul-halaman"><?= h($judul_form) ?></h1>

            <?php if ($galat): ?>
                <div class="alert alert-danger" role="alert">
                    <?php foreach ($galat as $g): ?><div><?= h($g) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" class="kartu p-3 p-md-4">
                <?php if (isset($id)): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif; ?>

                <div class="row g-3">
                    <?php $kolom_input('jenis', 'col-md-6'); ?>
                    <?php $kolom_input('ruas_jalan', 'col-md-6'); ?>
                    <?php $kolom_input('lokasi', 'col-12'); ?>

                    <div class="col-md-6">
                        <label class="form-label" for="x">Longitude (x)</label>
                        <input class="form-control" id="x" name="x" type="text" inputmode="decimal"
                               placeholder="107.6295962" value="<?= h($x_tampil) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="y">Latitude (y)</label>
                        <input class="form-control" id="y" name="y" type="text" inputmode="decimal"
                               placeholder="-6.9062049" value="<?= h($y_tampil) ?>">
                    </div>
                    <div class="col-12">
                        <div class="form-text">
                            Gunakan titik desimal (WGS 84). Jika koordinat belum ada, kosongkan keduanya:
                            data tetap tersimpan, tetapi tidak muncul di peta.
                        </div>
                    </div>

                    <?php $kolom_input('sumber', 'col-md-4'); ?>
                    <?php $kolom_input('tahun', 'col-md-4'); ?>
                    <?php $kolom_input('update_', 'col-md-4'); ?>
                    <?php $kolom_input('objectid', 'col-md-6'); ?>
                    <?php $kolom_input('no_', 'col-md-6'); ?>
                </div>

                <datalist id="daftar-jenis">
                    <?php foreach ($daftar_jenis as $j): ?><option value="<?= h($j['jenis']) ?>"><?php endforeach; ?>
                </datalist>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-merah"><?= h($teks_tombol) ?></button>
                    <a href="tabel.php" class="btn btn-outline-light">Batal</a>
                </div>
            </form>

        </div>
    </div>
</div>
