<?php
include "Koneksi.php";

// Pencarian berdasarkan nama
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

if ($cari !== "") {
    $sql = "SELECT * FROM mahasiswa WHERE nama LIKE ? ORDER BY nim ASC";
    $stmt = mysqli_prepare($koneksi, $sql);
    $keyword = "%" . $cari . "%";
    mysqli_stmt_bind_param($stmt, "s", $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $query = "SELECT * FROM mahasiswa ORDER BY nim ASC";
    $result = mysqli_query($koneksi, $query);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Mahasiswa</title>

<style>
table {
    border-collapse: collapse;
    width: 80%;
    margin-top: 15px;
}

th, td {
    border: 1px solid #333;
    padding: 6px;
}

th {
    background: #ddd;
}

/* Tombol Edit */
.btn-edit {
    display: inline-block;
    background-color: #2563eb;
    color: white;
    padding: 5px 10px;
    font-size: 13px;
    font-family: Arial, sans-serif;
    font-weight: 600;
    text-decoration: none;
    border-radius: 4px;
    transition: 0.2s;
}

.btn-edit:hover {
    background-color: #1d4ed8;
}

td {
    vertical-align: middle;
}

th, td {
    border: 1px solid #333;
    padding: 7px;
}

/* Tombol Cari */
.btn-cari {
    background-color: #28a745;
    color: white;
    padding: 7px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.btn-cari:hover {
    background-color: #218838;
}
</style>

</head>
<body>

<h2>Daftar Mahasiswa</h2>

<?php
if (isset($_GET["status"])) {
    echo "<p>Data berhasil disimpan atau diubah.</p>";
}
?>

<!-- Form Pencarian -->
<form method="GET" action="Tampil.php">
    <input type="text" name="cari"
    placeholder="Cari berdasarkan nama..."
    value="<?php echo htmlspecialchars($cari); ?>">

    <button type="submit" class="btn-cari">Cari</button>

    <a href="Tampil.php">Reset</a>
</form>

<table>
<tr>
    <th>No</th>
    <th>NIM</th>
    <th>Nama</th>
    <th>Jurusan</th>
    <th>Angkatan</th>
    <th>Email</th>
    <th>Tanggal_Lahir</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . htmlspecialchars($row["nim"]) . "</td>";
    echo "<td>" . htmlspecialchars($row["nama"]) . "</td>";
    echo "<td>" . htmlspecialchars($row["jurusan"]) . "</td>";
    echo "<td>" . $row["angkatan"] . "</td>";
    echo "<td>" . htmlspecialchars($row["email"] ?? "") . "</td>";
    echo "<td>" . htmlspecialchars($row["tanggal_lahir"] ?? "") . "</td>";

    echo "<td>
        <a class='btn-edit'
        href='from_ubah.php?id=" . $row["id"] . "'>Edit</a>
    </td>";

    echo "</tr>";
}
?>

</table>

<p><a href="from_tambah.php">Tambah data</a></p>

<p>Total: <?php echo mysqli_num_rows($result); ?> mahasiswa</p>

</body>
</html>