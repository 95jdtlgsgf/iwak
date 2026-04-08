<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {

    $nama       = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username   = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email      = mysqli_real_escape_string($koneksi, $_POST['email']);
    $alamat     = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_telepon = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    $password   = $_POST['password'];
    $confirm    = $_POST['confirm'];

    // validasi password
    if ($password !== $confirm) {
        $error = "Password tidak sama!";
    } else {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // cek username
        $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan!";
        } else {

            $insert = mysqli_query($koneksi, "INSERT INTO user 
            (nama, username, password, email, alamat, no_telepon) 
            VALUES 
            ('$nama', '$username', '$passwordHash', '$email', '$alamat', '$no_telepon')");

            if ($insert) {
                echo "<script>
                        alert('Register berhasil!');
                        window.location='login.php';
                      </script>";
            } else {
                $error = "Register gagal!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            height: 100vh;
        }
        .card {
            border-radius: 20px;
        }
        .form-control {
            border-radius: 10px;
        }
    </style>

<script>
function togglePassword(id) {
    var x = document.getElementById(id);
    x.type = x.type === "password" ? "text" : "password";
}
</script>

</head>

<body class="d-flex align-items-center justify-content-center">

<div class="container">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow-lg p-4">

<h3 class="text-center mb-4">📝 Register</h3>

<?php if (isset($error)) { ?>
<div class="alert alert-danger text-center">
    <?php echo $error; ?>
</div>
<?php } ?>

<form method="POST">

<input type="text" name="nama" class="form-control mb-3" placeholder="Nama Lengkap" required>
<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
<input type="text" name="alamat" class="form-control mb-3" placeholder="Alamat" required>
<input type="text" name="no_telepon" class="form-control mb-3" placeholder="No Telepon" required>

<div class="mb-3 position-relative">
    <input type="password" name="password" id="pass1" class="form-control" placeholder="Password" required>
    <span onclick="togglePassword('pass1')" style="position:absolute; right:15px; top:10px; cursor:pointer;">👁</span>
</div>

<div class="mb-3 position-relative">
    <input type="password" name="confirm" id="pass2" class="form-control" placeholder="Konfirmasi Password" required>
    <span onclick="togglePassword('pass2')" style="position:absolute; right:15px; top:10px; cursor:pointer;">👁</span>
</div>

<div class="d-grid mb-3">
    <button type="submit" name="register" class="btn btn-success">
        Register
    </button>
</div>

<div class="text-center">
    Sudah punya akun?<br>
    <a href="login.php" class="btn btn-outline-light mt-2">Login</a>
</div>

</form>

<hr>
<div class="text-center small">
    © 2026 Perpustakaan Digital
</div>

</div>
</div>
</div>
</div>

</body>
</html>