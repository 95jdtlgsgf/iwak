<?php
$koneksi = new mysqli("localhost", "root", "", "perpustakaan_prj");
if ($koneksi->connect_error) die("Koneksi gagal: " . $koneksi->connect_error);

// ambil data dari form
$id_buku = intval($_POST['id_buku']); // pastikan ada input id_buku
$jumlah = intval($_POST['jumlah']);   // jumlah yang ingin dipinjam

// 1. Ambil stok buku
$stmt = $koneksi->prepare("SELECT stok, judul FROM buku WHERE id_buku = ?");
$stmt->bind_param("i", $id_buku);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Buku tidak ditemukan.");
}

echo "Jumlah diminta: " . $jumlah . "<br>";
echo "Stok tersedia: " . $data['stok'] . "<br>";

// 2. Cek stok cukup
if ($jumlah > $data['stok']) {
    die("Stok tidak cukup!");
}

// 3. Kurangi stok sekaligus mencegah race condition
$update = $koneksi->prepare(
    "UPDATE buku SET stok = stok - ? WHERE id_buku = ? AND stok >= ?"
);
$update->bind_param("iii", $jumlah, $id_buku, $jumlah);
$update->execute();

if ($update->affected_rows == 0) {
    die("Stok tidak cukup untuk update.");
}

// 4. Simpan data peminjaman
$tgl_pinjam = date("Y-m-d H:i:s");
$status = "dipinjam";

$insert = $koneksi->prepare(
    "INSERT INTO peminjaman (id_buku, tanggal_meminjam, status_pinjamana) VALUES (?, ?, ?)"
);
$insert->bind_param("iss", $id_buku, $tgl_pinjam, $status);
$insert->execute();
if ($insert->affected_rows > 0) {
    echo "<script>alert('Buku berhasil dipinjam!');window.location='pinjam.php';</script>";
} else {
    echo "Gagal meminjam buku: " . $koneksi->error;
}
