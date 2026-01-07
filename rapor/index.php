<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

// Ambil data siswa untuk dropdown
$query_siswa = "SELECT * FROM siswa ORDER BY nama_siswa";
$result_siswa = mysqli_query($conn, $query_siswa);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rapor - Sistem Rapor Sekolah</title>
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
            <li><a href="../mapel/index.php"><i class="fas fa-book-open"></i> Mata Pelajaran</a></li>
            <li><a href="../guru/index.php"><i class="fas fa-user-tie"></i> Data Guru</a></li>
            <li><a href="../nilai/index.php"><i class="fas fa-chart-line"></i> Data Nilai</a></li>
            <li><a href="index.php" class="active"><i class="fas fa-print"></i> Cetak Rapor</a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1><i class="fas fa-print"></i> Cetak Rapor Siswa</h1>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>
        
        <div class="form-container" style="max-width: 600px;">
            <h2 class="form-title">Pilih Data untuk Rapor</h2>
            
            <form method="GET" action="cetak.php" target="_blank">
                <div class="form-group">
                    <label for="nis">Pilih Siswa</label>
                    <select id="nis" name="nis" class="form-control" required>
                        <option value="">Pilih Siswa</option>
                        <?php
                        while($row = mysqli_fetch_assoc($result_siswa)) {
                            echo "<option value='{$row['nis']}'>{$row['nis']} - {$row['nama_siswa']} - {$row['kelas']}</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <select id="semester" name="semester" class="form-control" required>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="tahun_ajaran">Tahun Ajaran</label>
                        <input type="text" id="tahun_ajaran" name="tahun_ajaran" class="form-control" value="2023/2024" required>
                    </div>
                </div>
                
                <div class="form-group" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-print"></i> Cetak Rapor
                    </button>
                    <a href="../dashboard.php" class="btn btn-secondary" style="margin-left: 10px;">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
            
            <div style="margin-top: 30px; padding: 20px; background-color: #f8f9fa; border-radius: 5px;">
                <h3 style="color: #2c3e50; margin-bottom: 15px;">Petunjuk Cetak Rapor:</h3>
                <ol style="color: #666;">
                    <li>Pilih siswa yang akan dicetak rapornya</li>
                    <li>Pilih semester (Ganjil atau Genap)</li>
                    <li>Masukkan tahun ajaran</li>
                    <li>Klik tombol "Cetak Rapor"</li>
                    <li>Rapor akan terbuka di tab baru dan siap untuk dicetak</li>
                </ol>
            </div>
        </div>
    </div>
</body>
</html>