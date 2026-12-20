<?php
require 'koneksi.php';

$id    = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$galat = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = ambil_input($_POST);
    $galat = validasi_input($nilai, $conn);

    if (!$galat) {
        try {
            $stmt = $conn->prepare(
                "UPDATE rambu SET objectid = ?, no_ = ?, jenis = ?, update_ = ?, ruas_jalan = ?,
                                  lokasi = ?, y = ?, x = ?, sumber = ?, tahun = ?
                 WHERE id = ?"
            );
            $stmt->bind_param(
                "ssssssddssi",
                $nilai['objectid'], $nilai['no_'], $nilai['jenis'], $nilai['update_'],
                $nilai['ruas_jalan'], $nilai['lokasi'], $nilai['y'], $nilai['x'],
                $nilai['sumber'], $nilai['tahun'], $id
            );
            $stmt->execute();

            sinkron_geom($conn, $id);                // perbarui kolom geom dari x dan y

            header("Location: tabel.php?pesan=edit");
            exit;
        } catch (mysqli_sql_exception $e) {
            $galat[] = "Data gagal diperbarui: " . $e->getMessage();
        }
    }
} else {
    // Ambil data yang akan diedit
    $stmt = $conn->prepare("SELECT objectid, no_, jenis, update_, ruas_jalan, lokasi, x, y, sumber, tahun
                            FROM rambu WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $nilai = $stmt->get_result()->fetch_assoc();

    if (!$nilai) {
        header("Location: tabel.php?pesan=tidakada");
        exit;
    }
}

$judul       = 'Edit data';
$halaman     = 'tabel';
$judul_form  = 'Edit data rambu';
$teks_tombol = 'Simpan perubahan';
include 'includes/header.php';
include 'includes/form_rambu.php';
include 'includes/footer.php';
