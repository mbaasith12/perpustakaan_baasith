<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "perpustakaan_baasith");

if (isset($_SESSION['user'])) {
    header("location:index.php");
    exit;
}

// --- PROSES LOGIN ---
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $pass = $_POST['pass'];

    $ambil = $koneksi->query("SELECT * FROM tb_user WHERE username='$username'");
    $data = $ambil->fetch_assoc();

    if ($data) {
        if (password_verify($pass, $data['password'])) {
            $_SESSION['user'] = $data['username'];
            $_SESSION['user_role'] = $data['level'];

            echo "<script>alert('Login berhasil sebagai {$data['level']}!'); window.location='index.php';</script>";
            exit;
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Halaman Login</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/custom.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <div class="row text-center">
            <div class="col-md-12">
                <br /><br />
                <h2>Halaman Login</h2>
                <br />
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-md-offset-4">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <strong>Masukkan Username dan Password</strong>
                    </div>
                    <div class="panel-body">
                        <form method="POST">
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-tag"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Username" required />
                            </div>

                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input type="password" name="pass" class="form-control" placeholder="Password" required />
                            </div>

                            <input type="submit" name="login" value="Login" class="btn btn-primary btn-block" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $pass = $_POST['pass'];

    $ambil = $koneksi->query("SELECT * FROM tb_user WHERE username='$username'");
    $data = $ambil->fetch_assoc();

    if ($data) {
        if (password_verify($pass, $data['password'])) {
            $_SESSION['user'] = $data;

            echo "<script>alert('Login berhasil sebagai {$data['level']}!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>
