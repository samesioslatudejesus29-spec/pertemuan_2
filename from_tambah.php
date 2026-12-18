<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
</head>
<body>

    <h2>Tambah Data Mahasiswa</h2>

    <form action="proses_tambah.php" method="post">

        <p>
            NIM:
            <input type="text" name="nim" maxlength="10" required>
        </p>

        <p>
            Nama:
            <input type="text" name="nama" maxlength="50" required>
        </p>

        <p>
            Jurusan:
            <select name="jurusan" required>
                <option value="">-- Pilih --</option>
                <option value="Informatika">Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknik Komputer">Teknik Komputer</option>
            </select>
        </p>

        <p>
            Angkatan:
            <input type="number" name="angkatan"
            min="2000" max="2099" required>
        </p>

        <p>
            Email:
            <input type="email"
            name="email" required>
        </p>

        <p>
            Tanggal_Lahir:
            <input type="date"
            name="tanggal_lahir" required>
        </p>

        <button type="submit">Simpan</button>

    </form>

    <br>

    <a href="Tampil.php">Lihat Data Mahasiswa</a>

</body>
</html>