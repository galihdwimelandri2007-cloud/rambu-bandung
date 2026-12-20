<?php
require 'koneksi.php';

$galat = [];
$nilai = ['x' => '', 'y' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = ambil_input($_POST);
    $galat = validasi_input($nilai, $conn);

    if (!$galat) {
        try {
            $stmt = $conn->prepare(
                "INSERT INTO rambu (objectid, no_, jenis, update_, ruas_jalan, lokasi, y, x, sumber, tahun)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "ssssssddss",
                $nilai['objectid'], $nilai['no_'], $nilai['jenis'], $nilai['update_'],
                $nilai['ruas_jalan'], $nilai['lokasi'], $nilai['y'], $nilai['x'],
                $nilai['sumber'], $nilai['tahun']
            );
            $stmt->execute();

            sinkron_geom($conn, $conn->insert_id);   // perbarui kolom geom dari x dan y

            header("Location: tabel.php?pesan=tambah");
            exit;
        } catch (mysqli_sql_exception $e) {
            $galat[] = "Data gagal disimpan: " . $e->getMessage();
        }
    }
}

$judul       = 'Tambah data';
$halaman     = 'tabel';
$judul_form  = 'Tambah data rambu';
$teks_tombol = 'Simpan data';
include 'includes/header.php';
include 'includes/form_rambu.php';
include 'includes/footer.php';
