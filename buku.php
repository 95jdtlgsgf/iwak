<?php
session_start();
include "koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h3>📚 Data Buku</h3>

<a href="admin.php" class="btn btn-secondary">⬅ Kembali</a>
<a href="tambah_buku.php" class="btn btn-primary">➕ Tambah Buku</a>

<table class="table table-bordered mt-3">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Penerbit</th>
    <th>Tahun</th>
     <th>Stock</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_array($data)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['judul']; ?></td>
    <td><?= $d['penulis']; ?></td>
    <td><?= $d['penerbit']; ?></td>
    <td><?= $d['tahun_terbit']; ?></td>\
    <td><?= $d['stok']; ?></td>    
     <td>
        <a href="edit_buku.php?id=<?= $d['id_buku']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus_buku.php?id=<?= $d['id_buku']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>