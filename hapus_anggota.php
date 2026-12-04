<?php
require_once "auth.php";
require_once "koneksi.php";

// Halaman ini hanya boleh dibuka lewat pengiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: data.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['pesan'] = "ID data tidak valid.";
    header('Location: data.php');
    exit;
}

$query = "DELETE FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die("Gagal menyiapkan perintah: " . htmlspecialchars(mysqli_error($koneksi)));
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    $_SESSION['pesan'] = "Data anggota berhasil dihapus.";
    header('Location: data.php');
    exit;
}

// Bila gagal: ambil pesan error dulu, baru tutup statement
$pesan = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
die("Gagal menghapus data: " . htmlspecialchars($pesan));