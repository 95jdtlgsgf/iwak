<?php
session_start();
$koneksi = mysqli_connect("localhost","root","","perpustakaan_prj");

if (!$koneksi) {
    die("Koneksi database gagal");
}

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {

        $_SESSION['user'] = $data;
        $_SESSION['level'] = $data['level'];

       
     if ($data['level'] == 'admin') {
    header("Location: admin.php");
} elseif ($data['level'] == 'peminjam') {
    header("Location: pinjam.php");
} else {
    header("Location: index.php");
}
exit;
exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Perpustakaan</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    height: 100vh;
}

.login-card {
    border-radius: 20px;
}

.form-control {
    border-radius: 10px;
}

.btn-custom {
    border-radius: 10px;
}
</style>

<script>
function toggleLoginPassword() {
    var x = document.getElementById("loginPassword");
    x.type = x.type === "password" ? "text" : "password";
}
</script>

</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card login-card shadow-lg p-4">

                <h3 class="text-center mb-4">📚 Login Perpustakaan</h3>

                <?php if (isset($error)) { ?>
                    <div class="alert alert-danger text-center">
                        <?php echo $error; ?>
                    </div>
                <?php } ?>

                <form method="post">

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3 position-relative">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="loginPassword" class="form-control" required>
                        <span onclick="toggleLoginPassword()" 
                              style="position:absolute; right:15px; top:38px; cursor:pointer;">
                              👁
                        </span>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" name="login" class="btn btn-primary btn-custom">
                            Login
                        </button>
                    </div>

                    <div class="text-center">
                        <span>Belum punya akun?</span><br>
                        <a href="register.php" class="btn btn-outline-danger btn-sm mt-2">
                            Register
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>