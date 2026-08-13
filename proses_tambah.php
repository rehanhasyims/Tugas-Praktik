<?php
$koneksi = mysqli_connect('localhost', 'root', '', 'sekolah');

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$nama  = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$kelas = $_POST['kelas'] ?? '';
$umur  = $_POST['umur'] ?? '';

if ($nama == '' || $email == '' || $kelas == '' || $umur == '') {
    die("Semua data harus diisi. <a href='tambah.php'>Kembali</a>");
}

$sql = "INSERT INTO siswa (nama, email, kelas, umur) VALUES ('$nama', '$email', '$kelas', '$umur')";
$hasil = mysqli_query($koneksi, $sql);

if ($hasil) {
    echo "Data siswa berhasil ditambahkan! <a href='index.php'>Lihat Data</a>";
} else {
    echo "Gagal menambahkan data: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>