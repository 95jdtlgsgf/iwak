<?php
// Koneksi database
$koneksi = new mysqli("localhost","root","","perpustakaan_prj");
if($koneksi->connect_error) die("Koneksi gagal: ".$koneksi->connect_error);

// =====================
// PROSES PINJAM
// =====================
if(isset($_POST['kembali'])){
    $id = intval($_POST['id_peminjam']);

    // Ambil data peminjaman
    $data = $koneksi->query("SELECT * FROM peminjaman WHERE id_peminjam=$id")->fetch_assoc();

    if($data){
        // Kembalikan stok
        $koneksi->query("
            UPDATE buku 
            SET stok = stok + ".$data['jumlah']." 
            WHERE id_buku = ".$data['id_buku']."
        ");

        // Update status
        $koneksi->query("
            UPDATE peminjaman 
            SET status_pinjamana = 'dikembalikan' 
            WHERE id_peminjam = $id
        ");
    }

    header("Location: admin_peminjam.php");
}

// =====================
// PROSES KEMBALIKAN
// =====================
if(isset($_POST['kembali'])){
    $id = intval($_POST['id_peminjam']);

    // Ambil data peminjaman
    $data = $koneksi->query("SELECT * FROM peminjaman WHERE id_peminjaman=$id")->fetch_assoc();

    if($data){
        // Kembalikan stok
        $koneksi->query("
            UPDATE buku 
            SET stok = stok + ".$data['jumlah']." 
            WHERE id_buku = ".$data['id_buku']."
        ");

        // Update status
        $koneksi->query("
            UPDATE peminjam 
            SET status_pinjamana    ='dikembalikan' 
            WHERE id_peminjam=$id
        ");
    }

    header("Location: admin_peminjam.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Peminjaman</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}

.container {
    width: 90%;
    margin: 30px auto;
}

h2 {
    margin-bottom: 10px;
    color: #333;
}

.card {
    background: #fff;
    padding: 20px;
    margin-bottom: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th {
    background: #4CAF50;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f9f9f9;
}

input {
    padding: 6px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    padding: 7px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
}

.btn-pinjam {
    background: #4CAF50;
    color: white;
}

.btn-kembali {
    background: #2196F3;
    color: white;
}

button:hover {
    opacity: 0.85;
}

@media (max-width: 768px) {
    table, th, td {
        font-size: 12px;
    }
}
</style>
</head>

<body>

<div class="container">

<div class="card">
<h2>📚 Daftar Buku</h2>

<table>
<tr>
<th>ID</th>
<th>Judul</th>
<th>Stok</th>
<th>Pinjam</th>
</tr>

<?php
$buku = $koneksi->query("SELECT * FROM buku");
while($b = $buku->fetch_assoc()):
?>
<tr>
<td><?= $b['id_buku'] ?></td>
<td><?= $b['judul'] ?></td>
<td><?= $b['stok'] ?></td>
<td>
<form method="post">
<input type="hidden" name="id_buku" value="<?= $b['id_buku'] ?>">
<input type="number" name="jumlah" min="1" max="<?= $b['stok'] ?>" value="1" required>
<input type="number" name="id_user" placeholder="User ID" required>
<button class="btn-pinjam" name="pinjam">Pinjam</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>

<div class="card">
<h2>📄 Data Peminjaman</h2>

<table>
<tr>
<th>ID</th>
<th>Buku</th>
<th>Jumlah</th>
<th>User</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php
$data = $koneksi->query("
SELECT p.*, b.judul 
FROM peminjaman p 
LEFT JOIN buku b ON p.id_buku=b.id_buku
");

while($row = $data->fetch_assoc()):
?>
<tr>
<td><?= $row['id_peminjam'] ?></td>
<td><?= $row['judul'] ?></td>
<td><?= $row['jumlah'] ?></td>
<td><?= $row['id_user'] ?></td>
<td>
<?php if($row['status_pinjamana']=="dipinjam"): ?>
<span style="color:orange; font-weight:600;">Dipinjam</span>
<?php else: ?>
<span style="color:green; font-weight:600;">Dikembalikan</span>
<?php endif; ?>
</td>
<td>
<?php if($row['status_pinjamana']=="dipinjam"): ?>
<form method="post">
<input type="hidden" name="id_peminjam" value="<?= $row['id_peminjam'] ?>">
<button class="btn-kembali" name="kembali">Kembalikan</button>
</form>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>

</div>

</body>
</html>