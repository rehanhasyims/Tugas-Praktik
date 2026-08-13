<?php
$koneksi = mysqli_connect('localhost', 'root', '', 'sekolah');

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$id = $_GET['id'] ?? '';
$query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Data Siswa</title>
</head>
<body>
    <h2>Form Ubah Data Siswa</h2>
    <form action="proses_update.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= $data['nama']; ?>"><br><br>

        <label>Umur:</label><br>
        <input type="number" name="umur" value="<?= $data['umur']; ?>"><br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>
</body>
</html>