<?php
$koneksi = mysqli_connect('localhost', 'root', '', 'sekolah');

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$id   = $_POST['id'] ?? '';
$nama = $_POST['nama'] ?? '';
$umur = $_POST['umur'] ?? '';

if ($id == '' || $nama == '' || $umur == '') {
    die("Semua data harus diisi.");
}

$sql = "UPDATE siswa SET nama = '$nama', umur = '$umur' WHERE id = '$id'";
$hasil = mysqli_query($koneksi, $sql);

if ($hasil) {
    echo "Data berhasil diperbarui! <a href='index.php'>Lihat Data</a>";
} else {
    echo "Gagal memperbarui data: " . mysqli_error($koneksi);
}
?>