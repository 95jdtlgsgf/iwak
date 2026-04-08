<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit;
    if($jumlah > $data['stock']){
    echo "<script>alert('Stock tidak cukup!');history.back();</script>";
    exit;
    }
    
}

$buku = mysqli_query($koneksi, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Peminjaman Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
}

.card-book {
    border-radius: 20px;
    transition: 0.3s;
}

.card-book:hover {
    transform: translateY(-5px);
}

.btn-custom {
    border-radius: 10px;
}

.header-box {
    background: white;
    border-radius: 20px;
    padding: 20px;
}
</style>

</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header-box shadow mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4>📚 Peminjaman Buku</h4>
            <small>Halo, <b><?= $_SESSION['user']['nama']; ?></b></small>
        </div>

        <div>
            <a href="index.php" class="btn btn-secondary btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>

    <!-- LIST BUKU -->
    <div class="row">

        <?php while($b = mysqli_fetch_array($buku)) { ?>
        <div class="col-md-4 mb-4">

            <div class="card card-book shadow p-3">

                <h5><?= $b['judul']; ?></h5>
                <p class="text-muted mb-1">✍ <?= $b['penulis']; ?></p>
                <p class="small"><?= $b['penerbit']; ?> (<?= $b['tahun_terbit']; ?>)</p>
                <p>
    📦 Stock: 
    <?php if($b['stok'] > 5){ ?>
        <span class="badge bg-success"><?= $b['stok']; ?></span>
    <?php } else { ?>
        <span class="badge bg-danger"><?= $b['stok']; ?></span>
    <?php } ?>
</p>

                <hr>

                <form action="proses_pinjam.php" method="POST">

                    <input type="hidden" name="id_buku" value="<?= $b['id_buku']; ?>">

                    <div class="mb-2">
                        <input type="number" name="jumlah" class="form-control" placeholder="Jumlah pinjam" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100 btn-custom">
                        📥 Pinjam Buku
                    </button>

                </form>

            </div>

        </div>
        <?php } ?>

    </div>

</div>

</body>
</html>