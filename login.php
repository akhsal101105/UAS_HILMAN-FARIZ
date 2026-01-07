<?php
session_start();
if(isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Rapor Sekolah</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="logo text-center" style="margin-bottom: 30px;">
                <i class="fas fa-graduation-cap" style="font-size: 3rem; color: #3498db;"></i>
                <h2 style="color: #2c3e50;">Login Sistem Rapor</h2>
            </div>
            
            <?php
            if(isset($_GET['error'])) {
                $error = $_GET['error'];
                if($error == 1) {
                    echo '<div class="alert alert-danger">Username atau password salah!</div>';
                } else if($error == 2) {
                    echo '<div class="alert alert-warning">Silakan login terlebih dahulu!</div>';
                }
            }
            ?>
            
            <form action="proses_login.php" method="POST">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>
            
            <div class="text-center mt-3">
                <p>Kembali ke <a href="index.php">Halaman Utama</a></p>
                <p style="font-size: 0.9rem; color: #777; margin-top: 20px;">
                    <strong>Default Login:</strong><br>
                    Username: admin<br>
                    Password: password
                </p>
            </div>
        </div>
    </div>
</body>
</html>