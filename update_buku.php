<?php
include "koneksi.php";

mysqli_query($koneksi, "UPDATE buku SET
judul='$_POST[judul]',
penulis='$_POST[penulis]',
penerbit='$_POST[penerbit]',
tahun_terbit='$_POST[tahun]',
deskripsi='$_POST[deskripsi]'
stock='$_POST[stock]'
WHERE id_buku='$_POST[id]'
");

header("location:buku.php");
?>