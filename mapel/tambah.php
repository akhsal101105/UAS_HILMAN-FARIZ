<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

// Proses tambah data
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_mapel = mysqli_real_escape_string($conn, $_POST['kode_mapel']);
    $nama_mapel = mysqli_real_escape_string($conn, $_POST['nama_mapel']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kkm = mysqli_real_escape_string($conn, $_POST['kkm']);
    
    $query = "INSERT INTO mata_pelajaran (kode_mapel, nama_mapel, kategori, kkm) 
              VALUES ('$kode_mapel', '$nama_mapel', '$kategori', '$kkm')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: index.php?pesan=tambah");
        exit();
    } else {
        $error = "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Pelajaran - Sistem Rapor Sekolah</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-graduation-cap"></i> Rapor Digital</h2>
            <p style="color: #bdc3c7; font-size: 0.9rem;">SMAN 10 Palembang</p>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="../dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="../siswa/index.php"><i class="fas fa-users"></i> Data Siswa</a></li>
            <li><a href="index.php" class="active"><i class="fas fa-book-open"></i> Mata Pelajaran</a></li>
            <li><a href="../guru/index.php"><i class="fas fa-user-tie"></i> Data Guru</a></li>
            <li><a href="../nilai/index.php"><i class="fas fa-chart-line"></i> Input Nilai</a></li>
            <li><a href="../rapor/index.php"><i class="fas fa-print"></i> Cetak Rapor</a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1><i class="fas fa-book-medical"></i> Tambah Mata Pelajaran</h1>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>
        
        <div class="form-container" style="max-width: 600px;">
            <h2 class="form-title">Form Tambah Mata Pelajaran</h2>
            
            <?php
            if(isset($error)) {
                echo '<div class="alert alert-danger">' . $error . '</div>';
            }
            ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="kode_mapel">Kode Mata Pelajaran</label>
                    <input type="text" id="kode_mapel" name="kode_mapel" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="nama_mapel">Nama Mata Pelajaran</label>
                    <input type="text" id="nama_mapel" name="nama_mapel" class="form-control" required>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Umum">Umum</option>
                            <option value="Kejuruan">Kejuruan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="kkm">KKM (Kriteria Ketuntasan Minimal)</label>
                        <input type="number" id="kkm" name="kkm" class="form-control" min="0" max="100" value="75" required>
                    </div>
                </div>
                
                <div class="form-group" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                    <a href="index.php" class="btn btn-secondary" style="margin-left: 10px;">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>