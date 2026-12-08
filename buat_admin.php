<?php 
require_once 'koneksi.php';

$username = "admin";
$password = "admin1234";
$nama_lengkap = "Admintranstlator";

$bash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "sss", $username, $bash, $nama_lengkap);

if (mysqli_stmt_execute($stmt)) {
    echo "user " . htmlspecialchars($username) . " berhasil dibuat";
} else {
    die("gagal: " . htmlspecialchars(mysqli_stmt_error($stmt)));
}


?>