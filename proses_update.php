<?php
require_once "auth.php";

// Halaman ini hanya boleh dibuka lewat pengiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: data.php');
    exit;
}

// 1. Ambil data dan bersihkan spasi di awal/akhir
$id            = (int) ($_POST['id'] ?? 0);
$no_anggota    = trim($_POST['no_anggota'] ?? '');
$nama_lengkap  = trim($_POST['nama_lengkap'] ?? '');
$email         = trim($_POST['email'] ?? '');
$no_hp         = trim($_POST['no_hp'] ?? '');
$jenis_anggota = trim($_POST['jenis_anggota'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');

// 2. Validasi di sisi server (aturannya sama dengan proses_anggota.php)
$ja_db  = array('Mahasiswa', 'Dosen', 'Tenaga Kependidikan');
$errors = array();

if ($id <= 0) {
    $errors[] = "ID data tidak valid.";
}

if (empty($no_anggota)) {
    $errors[] = "Nomor anggota tidak boleh kosong.";
} elseif (!ctype_digit($no_anggota)) {
    $errors[] = "Nomor anggota hanya boleh berisi angka.";
} elseif (strlen($no_anggota) > 15) {
    $errors[] = "Nomor anggota maksimal 15 digit.";
}

if (empty($nama_lengkap)) {
    $errors[] = "Nama lengkap tidak boleh kosong.";
} elseif (strlen($nama_lengkap) > 100) {
    $errors[] = "Nama lengkap maksimal 100 karakter.";
}

if (empty($email)) {
    $errors[] = "Email tidak boleh kosong.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
} elseif (strlen($email) > 100) {
    $errors[] = "Email maksimal 100 karakter.";
}

if (empty($no_hp)) {
    $errors[] = "Nomor HP tidak boleh kosong.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
    $errors[] = "Nomor HP harus 10 sampai 13 digit.";
}

if (empty($jenis_anggota)) {
    $errors[] = "Jenis anggota wajib dipilih.";
} elseif (!in_array($jenis_anggota, $ja_db, true)) {
    $errors[] = "Jenis anggota tidak valid.";
}

if (empty($alamat)) {
    $errors[] = "Alamat tidak boleh kosong.";
}

// 3. Bila semua data valid, update ke database
$pesan_db = "";

if (empty($errors)) {
    require_once "koneksi.php";

    $query = "UPDATE anggota SET no_anggota=?, nama_lengkap=?, email=?, no_hp=?, jenis_anggota=?, alamat=? WHERE id=?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt,
            "ssssssi",
            $no_anggota,
            $nama_lengkap,
            $email,
            $no_hp,
            $jenis_anggota,
            $alamat,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            $_SESSION['pesan'] = "Data anggota berhasil diupdate.";
            header("Location: data.php");
            exit;
        }

        $pesan_db = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Update Data Anggota</title>
<style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h1 { color: #1f3864; }
    .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; }
</style>
</head>
<body>
<?php if (!empty($errors)) { ?>

    <h1>Data Tidak Valid</h1>
    <p class="gagal">Data belum dapat diupdate. Perbaiki kesalahan:</p>
    <ul>
    <?php foreach ($errors as $pesan) { ?>
        <li><?php echo htmlspecialchars($pesan); ?></li>
    <?php } ?>
    </ul>

<?php } else { ?>

    <h1>Data Gagal Diupdate</h1>
    <p class="gagal">Terjadi kesalahan saat mengupdate data di database.</p>
    <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>

<?php } ?>

<p><a href="javascript:history.back()">Kembali dan perbaiki data</a></p>
</body>
</html>