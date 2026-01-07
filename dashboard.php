<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php?error=2");
    exit();
}

include 'koneksi.php';

// Hitung jumlah data
$query_siswa = "SELECT COUNT(*) as total FROM siswa";
$result_siswa = mysqli_query($conn, $query_siswa);
$row_siswa = mysqli_fetch_assoc($result_siswa);
$total_siswa = $row_siswa['total'];

$query_mapel = "SELECT COUNT(*) as total FROM mata_pelajaran";
$result_mapel = mysqli_query($conn, $query_mapel);
$row_mapel = mysqli_fetch_assoc($result_mapel);
$total_mapel = $row_mapel['total'];

$query_guru = "SELECT COUNT(*) as total FROM guru";
$result_guru = mysqli_query($conn, $query_guru);
$row_guru = mysqli_fetch_assoc($result_guru);
$total_guru = $row_guru['total'];

$query_nilai = "SELECT COUNT(*) as total FROM nilai";
$result_nilai = mysqli_query($conn, $query_nilai);
$row_nilai = mysqli_fetch_assoc($result_nilai);
$total_nilai = $row_nilai['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Rapor Sekolah</title>
    <link rel="stylesheet" href="style.css">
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
            <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="siswa/index.php"><i class="fas fa-users"></i> Data Siswa</a></li>
            <li><a href="mapel/index.php"><i class="fas fa-book-open"></i> Mata Pelajaran</a></li>
            <li><a href="guru/index.php"><i class="fas fa-user-tie"></i> Data Guru</a></li>
            <li><a href="nilai/index.php"><i class="fas fa-chart-line"></i> Input Nilai</a></li>
            <li><a href="rapor/index.php"><i class="fas fa-print"></i> Cetak Rapor</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1>Dashboard Sistem</h1>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['nama_lengkap']; ?> (<?php echo $_SESSION['level']; ?>)</span>
            </div>
        </div>
        
        <!-- Cards -->
        <div class="card-container">
            <div class="card">
                <div class="card-header">
                    <h3>Jumlah Siswa</h3>
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-body">
                    <h2><?php echo $total_siswa; ?></h2>
                    <p>Total siswa terdaftar</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Mata Pelajaran</h3>
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="card-body">
                    <h2><?php echo $total_mapel; ?></h2>
                    <p>Total mata pelajaran</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Data Guru</h3>
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="card-body">
                    <h2><?php echo $total_guru; ?></h2>
                    <p>Total guru terdaftar</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Nilai Terinput</h3>
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="card-body">
                    <h2><?php echo $total_nilai; ?></h2>
                    <p>Total data nilai</p>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="table-container">
            <h2 style="margin-bottom: 20px; color: #2c3e50;">Aktivitas Terbaru</h2>
            
            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 300px;">
                    <h3 style="color: #3498db; margin-bottom: 15px;">Menu Cepat</h3>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                        <a href="siswa/tambah.php" class="btn btn-primary" style="display: block; text-align: center;">
                            <i class="fas fa-user-plus"></i> Tambah Siswa
                        </a>
                        <a href="mapel/tambah.php" class="btn btn-success" style="display: block; text-align: center;">
                            <i class="fas fa-book-medical"></i> Tambah Mapel
                        </a>
                        <a href="nilai/tambah.php" class="btn btn-warning" style="display: block; text-align: center;">
                            <i class="fas fa-edit"></i> Input Nilai
                        </a>
                        <a href="rapor/index.php" class="btn btn-danger" style="display: block; text-align: center;">
                            <i class="fas fa-print"></i> Cetak Rapor
                        </a>
                    </div>
                </div>
                
                <div style="flex: 1; min-width: 300px;">
                    <h3 style="color: #3498db; margin-bottom: 15px;">Sistem Info</h3>
                    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px;">
                        <p><strong>Nama Sistem:</strong> Rapor Digital SMAN 10 Palembang</p>
                        <p><strong>Versi:</strong> 1.0.0</p>
                        <p><strong>Pengembang:</strong> Tim IT Sekolah</p>
                        <p><strong>Tahun Ajaran:</strong> 2023/2024</p>
                        <p><strong>Semester:</strong> Ganjil</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>