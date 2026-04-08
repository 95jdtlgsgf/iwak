<?php
include "koneksi.php";

mysqli_query($koneksi, "INSERT INTO buku 
(judul, penulis, penerbit, tahun_terbit, deskripsi)
VALUES 
('$_POST[judul]','$_POST[penulis]','$_POST[penerbit]','$_POST[tahun]','$_POST[deskripsi]')
");

header("location:buku.php");
?>
<form method="POST" action="proses_tambah.php">
    <input type="text" name="judul" placeholder="Judul" class="form-control mb-2" required>
    <input type="text" name="penulis" placeholder="Penulis" class="form-control mb-2" required>
    <input type="text" name="penerbit" placeholder="Penerbit" class="form-control mb-2" required>
    <input type="text" name="tahun" placeholder="Tahun" class="form-control mb-2" required>
    <textarea name="deskripsi" placeholder="Deskripsi" class="form-control mb-2"></textarea>
<div class="mb-3">
    <label>Stok Buku</label>
    <input type="number" name="stok" class="form-control" required>
</div>
    <button class="btn btn-success">Simpan</button>
</form>