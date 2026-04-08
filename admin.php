<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit;
}

if($_SESSION['level'] != 'admin'){
    echo "<script>alert('Akses hanya untuk admin!'); location.href='index.php';</script>";
    exit;
}

// ambil data
$users = mysqli_query($koneksi, "SELECT * FROM user");
$buku = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku");
$total_buku = mysqli_fetch_assoc($buku);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
            background: #f4f6f9;
        }
        .sidebar {
            height: 100vh;
            background: #343a40;
            color: white;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 8px;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .content {
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">
            <h4>👑 Admin</h4>
            <hr>

            <a href="admin_peminjaman.php">📊 Data Peminjaman</a>
            <a href="user.php">👤 Data User</a>
           <a href="buku.php">📚 Data Buku</a>

            <hr>
            <a href="index.php">⬅ Kembali</a>
            <a href="logout.php">🚪 Logout</a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 content">

            <h3>Dashboard Admin</h3>
            <p>Selamat datang, <b><?= $_SESSION['user']['nama']; ?></b></p>

            <div class="row">
                <div class="col-md-6">
                    <div class="card bg-primary text-white p-3 mb-3">
                        Total User: <?= mysqli_num_rows($users); ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card bg-success text-white p-3 mb-3">
                        Total Buku: <?= $total_buku['total']; ?>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-dark text-white">
                    Data User
                </div>
                <div class="card-body">

                    <table class="table table-bordered">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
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
                        </tr>
                        <?php } ?>

                    </table>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>