<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

$nis = $_GET['nis'] ?? '';

// Ambil data siswa berdasarkan NIS
$query = "SELECT * FROM siswa WHERE nis = '$nis'";
$result = mysqli_query($conn, $query);
$siswa = mysqli_fetch_assoc($result);

if(!$siswa) {
    header("Location: index.php");
    exit();
}

// Proses update data
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama_siswa = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $tahun_ajaran = mysqli_real_escape_string($conn, $_POST['tahun_ajaran']);
    
    $query = "UPDATE siswa SET 
              nama_siswa = '$nama_siswa',
              jenis_kelamin = '$jenis_kelamin',
              tanggal_lahir = '$tanggal_lahir',
              alamat = '$alamat',
              kelas = '$kelas',
              tahun_ajaran = '$tahun_ajaran'
              WHERE nis = '$nis'";
    
    if(mysqli_query($conn, $query)) {
        header("Location: index.php?pesan=edit");
        exit();
    } else {
        $error = "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - Sistem Rapor Sekolah</title>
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
            <li><a href="index.php" class="active"><i class="fas fa-users"></i> Data Siswa</a></li>
            <li><a href="../mapel/index.php"><i class="fas fa-book-open"></i> Mata Pelajaran</a></li>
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
            <h1><i class="fas fa-edit"></i> Edit Data Siswa</h1>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>
        
        <div class="form-container" style="max-width: 800px;">
            <h2 class="form-title">Form Edit Siswa</h2>
            
            <?php
            if(isset($error)) {
                echo '<div class="alert alert-danger">' . $error . '</div>';
            }
            ?>
            
            <form method="POST" action="">
                <input type="hidden" name="nis" value="<?php echo $siswa['nis']; ?>">
                
                <div class="form-group">
                    <label for="nis">NIS (Nomor Induk Siswa)</label>
                    <input type="text" id="nis" class="form-control" value="<?php echo $siswa['nis']; ?>" disabled>
                    <small style="color: #777;">NIS tidak dapat diubah</small>
                </div>
                
                <div class="form-group">
                    <label for="nama_siswa">Nama Lengkap Siswa</label>
                    <input type="text" id="nama_siswa" name="nama_siswa" class="form-control" value="<?php echo $siswa['nama_siswa']; ?>" required>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                            <option value="L" <?php echo $siswa['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?php echo $siswa['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" value="<?php echo $siswa['tanggal_lahir']; ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" class="form-control" rows="3"><?php echo $siswa['alamat']; ?></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <select id="kelas" name="kelas" class="form-control" required>
                            <option value="X" <?php echo $siswa['kelas'] == 'X' ? 'selected' : ''; ?>>Kelas X</option>
                            <option value="XI" <?php echo $siswa['kelas'] == 'XI' ? 'selected' : ''; ?>>Kelas XI</option>
                            <option value="XII" <?php echo $siswa['kelas'] == 'XII' ? 'selected' : ''; ?>>Kelas XII</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="tahun_ajaran">Tahun Ajaran</label>
                        <input type="text" id="tahun_ajaran" name="tahun_ajaran" class="form-control" value="<?php echo $siswa['tahun_ajaran']; ?>" required>
                    </div>
                </div>
                
                <div class="form-group" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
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