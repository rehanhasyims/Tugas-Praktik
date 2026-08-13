<?php
$koneksi = mysqli_connect('localhost', 'root', '', 'sekolah');

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$id = $_GET['id'] ?? '';

if ($id != '') {
    $sql = "DELETE FROM siswa WHERE id = '$id'";
    $hasil = mysqli_query($koneksi, $sql);

    if ($hasil) {
        echo "Data berhasil dihapus! <a href='index.php'>Kembali</a>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    echo "ID tidak ditemukan.";
}
?>  