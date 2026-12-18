<?php
include "Koneksi.php";

// Mengambil data dari form
$nim = trim($_POST["nim"]);
$nama = trim($_POST["nama"]);
$jurusan = trim($_POST["jurusan"]);
$angkatan = (int) $_POST["angkatan"];
$email = trim($_POST["email"]);
$tanggal_lahir = trim($_POST["tanggal_lahir"]);

// Validasi NIM hanya boleh angka
if (!ctype_digit($nim)) {
    die("NIM hanya boleh berisi angka!
    <a href='from_tambah.php'>Kembali</a>");
}

// Memeriksa data kosong
if (
    $nim == "" || $nama == "" || $jurusan == ""
) {
    die("Semua data harus diisi!
    <a href='from_tambah.php'>Kembali</a>");
}

// Query untuk menyimpan data
$sql = "INSERT INTO mahasiswa
(nim, nama, jurusan, angkatan, email, tanggal_lahir)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssiss",
    $nim,
    $nama,
    $jurusan,
    $angkatan,
    $email,
    $tanggal_lahir
);

// Menjalankan query
try {
    mysqli_stmt_execute($stmt);

    header("Location: Tampil.php?status=sukses");
    exit;

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {
        echo "NIM sudah terdaftar!";
    } else {
        echo "Gagal menyimpan data: " . $e->getMessage();
    }

    echo "<br><a href='from_tambah.php'>Kembali</a>";
}

mysqli_stmt_close($stmt);
?>