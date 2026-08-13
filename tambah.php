<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Siswa</title>
</head>
<body>

<h2>Form Tambah Data Siswa</h2>
<form action="proses_tambah.php" method="POST">
    <label>Nama:</label><br>
    <input type="text" name="nama"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <label>Kelas:</label><br>
    <input type="text" name="kelas"><br><br>

    <label>Umur:</label><br>
    <input type="number" name="umur"><br><br>

    <button type="submit">Simpan</button>
    <a href="index.php">Batal</a>
</form>

</body>
</html>