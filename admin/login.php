<?php
session_start();
if (file_exists("../config/koneksi.php")) { include "../config/koneksi.php"; } 
elseif (file_exists("config.php")) { include "config.php"; }

if (!isset($koneksi)) {
    if (isset($conn)) { $koneksi = $conn; }
    elseif (isset($db)) { $koneksi = $db; }
}

$error_message = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin_logged'] = true;
        $_SESSION['id_admin'] = $row['id_admin'];
        $_SESSION['username'] = $row['username'];
        
        echo "<script>alert('Login Berhasil!'); window.location='dashboard.php';</script>";
        exit();
    } else {
        $error_message = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pelayanan Desa - Login Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body, html { height: 100%; margin: 0; font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f4f7f6; }
        .login-container { height: 100vh; display: flex; }
        
        .login-sidebar {
            background: linear-gradient(135deg, #114b3e 0%, #1a5f7a 100%);
            width: 55%; display: flex; flex-direction: column;
            justify-content: center; align-items: center; color: white;
            padding: 40px; position: relative; border-right: 5px solid #f5af19;
        }
        
        .login-form-area { width: 45%; background: #ffffff; display: flex; flex-direction: column; justify-content: center; padding: 60px; }
        .form-control-custom { height: 50px; border-radius: 8px; border: 1.5px solid #ced4da; padding-left: 45px; font-weight: 500; }
        .form-control-custom:focus { border-color: #114b3e; box-shadow: 0 0 0 0.2rem rgba(17, 75, 62, 0.15); }
        .input-group-icon { position: absolute; left: 15px; top: 15px; color: #a0a0a0; z-index: 10; }
        
        .btn-login {
            background: linear-gradient(135deg, #114b3e 0%, #1a5f7a 100%);
            border: none; height: 50px; border-radius: 8px; font-size: 16px; font-weight: bold; color: white;
        }
        .btn-login:hover { color: white; filter: brightness(1.1); }
        .text-custom-green { color: #114b3e !important; }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-sidebar d-none d-md-flex">
            <img src="/DESA/assets/img/logo.png" width="130" height="130" class="mb-4 shadow-sm" alt="Logo Desa" style="object-fit: contain;">
            <h1 class="font-weight-bold text-center text-uppercase mb-2" style="letter-spacing: 1px; font-size: 30px;">Kalurahan Kebonagung</h1>
            <p class="text-light text-center px-4" style="font-size: 15px; opacity: 0.85;">
                Sistem Informasi Manajemen Pelayanan Administrasi Publik & Pengaduan Masalah Warga Terintegrasi Berbasis Web.
            </p>
        </div>

        <div class="login-form-area">
            <div class="mx-auto w-100" style="max-width: 420px;">
                <div class="mb-4">
                    <h3 class="font-weight-bold text-dark mb-1">Login Administrator</h3>
                    <p class="text-muted small">Silakan masukkan kredensial akun Anda.</p>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger border-0 p-3 mb-4 small font-weight-bold" style="border-radius: 8px;">
                        <?= $error_message; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="form-group position-relative mb-3">
                        <i class="fas fa-user input-group-icon"></i>
                        <input type="text" name="username" class="form-control form-control-custom" placeholder="Username Anda" required>
                    </div>

                    <div class="form-group position-relative mb-4">
                        <i class="fas fa-lock input-group-icon"></i>
                        <input type="password" name="password" class="form-control form-control-custom" placeholder="Password Sistem" required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 small">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="rememberMe">
                            <label class="custom-control-label text-muted" for="rememberMe">Ingat Saya</label>
                        </div>
                        <!-- LINK KUNCI: Menghindari loop back url ganda -->
                        <a href="/DESA/index.php" class="text-custom-green font-weight-bold text-decoration-none"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Portal</a>
                    </div>

                    <button type="submit" name="login" class="btn btn-login btn-block shadow"><i class="fas fa-sign-in-alt mr-2"></i> Masuk Ke Dashboard</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>