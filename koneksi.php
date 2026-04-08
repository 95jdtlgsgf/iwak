<?php
$koneksi = mysqli_connect("localhost", "root", "", "perpustakaan_prj");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
