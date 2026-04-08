<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit;
}

// ambil id
$id = $_GET['id'];

// ambil data user
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$id'");
$user = mysqli_fetch_array($query);

// kalau data ga ada
if(!$user){
    echo "User tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h3>Edit User</h3>

    <form method="POST" action="update_user.php">
        <input type="hidden" name="id" value="<?= $user['id_user']; ?>">

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= $user['nama']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?= $user['username']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= $user['email']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="level" class="form-control">
                <option value="admin" <?= $user['level']=='admin'?'selected':''; ?>>Admin</option>
                <option value="petugas" <?= $user['level']=='petugas'?'selected':''; ?>>Petugas</option>
                <option value="peminjam" <?= $user['level']=='peminjam'?'selected':''; ?>>Peminjam</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="user.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>