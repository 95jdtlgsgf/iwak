<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit;
}

if($_SESSION['level'] != 'admin'){
    header("location:index.php");
    exit;
}


$users = mysqli_query($koneksi, "SELECT * FROM user");
?>


<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9;">

<div class="container mt-5">

<h3>👤 Data User</h3>

<a href="admin.php" class="btn btn-secondary mb-3">⬅ Kembali</a>


<!-- NOTIF -->
<?php if(isset($_SESSION['success'])){ ?>
<div class="alert alert-success">
    <?= $_SESSION['success']; ?>
</div>
<?php unset($_SESSION['success']); } ?>

<?php if(isset($_SESSION['error'])){ ?>
<div class="alert alert-danger">
    <?= $_SESSION['error']; ?>
</div>
<?php unset($_SESSION['error']); } ?>

<table class="table table-bordered table-striped">

<tr class="table-dark">
    <th>No</th>
    <th>Nama</th>
    <th>Username</th>
    <th>Email</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($u = mysqli_fetch_array($users)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $u['nama']; ?></td>
    <td><?= $u['username']; ?></td>
    <td><?= $u['email']; ?></td>
    <td>
        <?php
        if($u['level']=='admin'){
            echo "<span class='badge bg-danger'>Admin</span>";
        }elseif($u['level']=='petugas'){
            echo "<span class='badge bg-warning'>Petugas</span>";
        }else{
            echo "<span class='badge bg-primary'>Peminjam</span>";
        }
        ?>
    </td>

    <td>
        <!-- EDIT -->
     <a href="edit_user.php?id=<?= $u['id_user']; ?>" class="btn btn-warning btn-sm">
    Edit
</a>

<a href="hapus_user.php?id=<?= $u['id_user']; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Yakin hapus?')">
    Hapus
</a>
    </td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>