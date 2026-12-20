<?php
/*
 * koneksi.php
 * Dipanggil semua halaman dengan: require 'koneksi.php';
 * Isi: (1) konfigurasi, (2) koneksi MySQL, (3) fungsi bantu.
 */

// ---------- 1. Konfigurasi ----------
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "pgweb_rambu";

// Layanan WMS GeoServer (workspace pgweb, layer rambu)
define('WMS_URL',   'http://localhost:8080/geoserver/pgweb/wms');
define('WMS_LAYER', 'pgweb:rambu');

// Layanan WFS GeoServer (layer yang sama dengan WMS), dipanggil lewat wfs.php
define('WFS_URL',   'http://localhost:8080/geoserver/pgweb/wfs');

// Syarat sebuah rambu punya titik di peta (dipakai di semua halaman agar angkanya konsisten)
define('SQL_BERTITIK', 'geom IS NOT NULL AND NOT (x = 0 AND y = 0)');

// ---------- 2. Koneksi ----------
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // error MySQL menjadi exception

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// ---------- 3. Fungsi bantu ----------

// Mengamankan teks sebelum dicetak ke HTML
function h($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Kolom yang boleh diisi lewat form (nama kolom => label)
function medan_form()
{
    return [
        'objectid'   => 'ObjectID',
        'no_'        => 'Nomor',
        'jenis'      => 'Jenis rambu',
        'ruas_jalan' => 'Ruas jalan',
        'lokasi'     => 'Lokasi',
        'update_'    => 'Update',
        'sumber'     => 'Sumber anggaran',
        'tahun'      => 'Tahun',
    ];
}

// Membaca struktur tabel rambu langsung dari database (tipe kolom, boleh NULL atau tidak)
function info_kolom($conn)
{
    static $info = null;
    if ($info === null) {
        $info = [];
        $r = $conn->query("SHOW COLUMNS FROM rambu");
        while ($k = $r->fetch_assoc()) {
            $info[$k['Field']] = $k;
        }
    }
    return $info;
}

// Jenis input HTML yang sesuai dengan tipe kolom
function tipe_input($kolom)
{
    $t = strtolower($kolom['Type']);
    if (preg_match('/int|decimal|double|float|numeric/', $t)) return 'number';
    if ($t === 'date') return 'date';
    return 'text';
}

// Kolom wajib diisi jika NOT NULL, tanpa nilai default, dan bukan auto_increment
function kolom_wajib($kolom)
{
    return $kolom['Null'] === 'NO'
        && $kolom['Default'] === null
        && stripos($kolom['Extra'], 'auto_increment') === false;
}

// Mengambil isi form dari $_POST: teks kosong menjadi NULL
function ambil_input($sumber)
{
    $d = [];
    foreach (medan_form() as $kolom => $label) {
        $v = isset($sumber[$kolom]) ? trim($sumber[$kolom]) : '';
        $d[$kolom] = ($v === '') ? null : $v;
    }
    $d['x'] = isset($sumber['x']) ? trim($sumber['x']) : '';
    $d['y'] = isset($sumber['y']) ? trim($sumber['y']) : '';
    return $d;
}

// Memeriksa isi form. Mengembalikan daftar pesan galat (kosong = valid).
function validasi_input(array &$d, $conn)
{
    $galat = [];
    $info  = info_kolom($conn);

    foreach (medan_form() as $kolom => $label) {
        $v = $d[$kolom];
        $k = $info[$kolom] ?? null;
        $wajib = ($kolom === 'jenis') || ($k && kolom_wajib($k));
        if ($v === null && $wajib) {
            $galat[] = "$label wajib diisi.";
        } elseif ($v !== null && $k && tipe_input($k) === 'number' && !is_numeric($v)) {
            $galat[] = "$label harus berupa angka.";
        }
    }

    // Koordinat: kosong semua = 0,0 (data tetap tersimpan, tidak tampil di peta)
    $x = str_replace(',', '.', $d['x']);
    $y = str_replace(',', '.', $d['y']);
    if ($x === '' && $y === '') {
        $d['x'] = 0.0;
        $d['y'] = 0.0;
    } elseif (!is_numeric($x) || !is_numeric($y)) {
        $galat[] = "Longitude dan latitude harus berupa angka. Isi keduanya, atau kosongkan keduanya.";
    } else {
        $d['x'] = (float)$x;
        $d['y'] = (float)$y;
        $nol = ($d['x'] == 0 && $d['y'] == 0);
        if (!$nol && ($d['x'] < 95 || $d['x'] > 141 || $d['y'] < -11 || $d['y'] > 6)) {
            $galat[] = "Koordinat di luar wilayah Indonesia. Periksa apakah longitude dan latitude tertukar.";
        }
    }
    return $galat;
}

// Memperbarui kolom geom dari x (longitude) dan y (latitude).
// Koordinat 0,0 atau kosong menghasilkan geom NULL.
// Dipanggil setiap kali data ditambah atau diedit.
function sinkron_geom($conn, $id)
{
    // SRID mengikuti geom yang sudah ada di tabel agar sama dengan data lama
    $srid = 4326;
    try {
        $r = $conn->query("SELECT ST_SRID(geom) AS s FROM rambu WHERE geom IS NOT NULL LIMIT 1");
        if ($baris = $r->fetch_assoc()) {
            $srid = (int)$baris['s'];
        }
    } catch (mysqli_sql_exception $e) {
        // pakai SRID bawaan
    }

    $stmt = $conn->prepare(
        "UPDATE rambu
         SET geom = IF(x IS NULL OR y IS NULL OR (x = 0 AND y = 0), NULL,
                       ST_GeomFromText(CONCAT('POINT(', x, ' ', y, ')'), ?))
         WHERE id = ?"
    );
    $stmt->bind_param("ii", $srid, $id);
    $stmt->execute();
}
