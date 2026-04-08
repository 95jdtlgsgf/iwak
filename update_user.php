<?php
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$email = $_POST['email'];
$level = $_POST['level'];

$query = "UPDATE user SET
            nama='$nama',
            username='$username',
            email='$email',
            level='$level'
          WHERE id_user='$id'";

if(mysqli_query($koneksi, $query)){
    echo "<script>alert('User berhasil diupdate'); location.href='user.php';</script>";
} else {
    echo "ERROR: " . mysqli_error($koneksi);
}
?>