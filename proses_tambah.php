<?php
include "koneksi.php";

// cek apakah data dikirim
if(isset($_POST['judul'])){

    $judul     = $_POST['judul'];
    $penulis   = $_POST['penulis'];
    $penerbit  = $_POST['penerbit'];
    $tahun     = $_POST['tahun'];
    $deskripsi = $_POST['deskripsi'];
    $stok      = $_POST['stok'];

    // query insert
    $query = mysqli_query($koneksi, "INSERT INTO buku 
    (judul, penulis, penerbit, tahun_terbit, deskripsi, stok)
    VALUES 
    ('$judul', '$penulis', '$penerbit', '$tahun', '$deskripsi', '$stok')
    ");

    if($query){
        echo "<script>
            alert('Buku berhasil ditambahkan!');
            window.location='buku.php';
        </script>";
    } else {
        echo "ERROR: " . mysqli_error($koneksi);
    }

}else{
    echo "Akses tidak valid!";
}
?>