<?php
require 'koneksi.php';

// Hapus hanya lewat form POST (tombol Hapus di tabel), bukan lewat link biasa
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: tabel.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

$stmt = $conn->prepare("DELETE FROM rambu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: tabel.php?pesan=" . ($stmt->affected_rows > 0 ? "hapus" : "tidakada"));
exit;
