<?php
include 'koneksi.php';

$sql = "SELECT * FROM siswa";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px 0; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { text-decoration: none; margin-right: 8px; }
    </style>
</head>
<body>

<h2>Daftar Siswa Sekolah</h2>
<a href="tambah.php">+ Tambah Data Siswa</a>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while ($siswa = mysqli_fetch_assoc($query)) : 
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $siswa['id']; ?></td>
            <td><?= $siswa['nama']; ?></td>
            <td><?= $siswa['email'] ?? '-'; ?></td>
            <td><?= $siswa['kelas'] ?? '-'; ?></td>
            <td>
                <a href="edit.php?id=<?= $siswa['id']; ?>">Edit</a> | 
                <a href="hapus.php?id=<?= $siswa['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>