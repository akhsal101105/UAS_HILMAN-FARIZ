<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

// Ambil data mata pelajaran untuk dropdown
$query_mapel = "SELECT * FROM mata_pelajaran ORDER BY nama_mapel";
$result_mapel = mysqli_query($conn, $query_mapel);

// Proses tambah data
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama_guru = mysqli_real_escape_string($conn, $_POST['nama_guru']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $mapel_diampu = mysqli_real_escape_string($conn, $_POST['mapel_diampu']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    
    $query = "INSERT INTO guru (nip, nama_guru, jenis_kelamin, mapel_diampu, no_telp) 
              VALUES ('$nip', '$nama_guru', '$jenis_kelamin', '$mapel_diampu', '$no_telp')";
    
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
    <title>Tambah Guru - Sistem Rapor Sekolah</title>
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
            <li><a href="index.php" class="active"><i class="fas fa-user-tie"></i> Data Guru</a></li>
            <li><a href="../nilai/index.php"><i class="fas fa-chart-line"></i> Input Nilai</a></li>
            <li><a href="../rapor/index.php"><i class="fas fa-print"></i> Cetak Rapor</a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1><i class="fas fa-user-plus"></i> Tambah Data Guru</h1>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>
        
        <div class="form-container" style="max-width: 600px;">
            <h2 class="form-title">Form Tambah Guru</h2>
            
            <?php
            if(isset($error)) {
                echo '<div class="alert alert-danger">' . $error . '</div>';
            }
            ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nip">NIP (Nomor Induk Pegawai)</label>
                    <input type="text" id="nip" name="nip" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="nama_guru">Nama Lengkap Guru</label>
                    <input type="text" id="nama_guru" name="nama_guru" class="form-control" required>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="mapel_diampu">Mata Pelajaran yang Diampu</label>
                        <select id="mapel_diampu" name="mapel_diampu" class="form-control">
                            <option value="">Pilih Mata Pelajaran (opsional)</option>
                            <?php
                            while($row = mysqli_fetch_assoc($result_mapel)) {
                                echo "<option value='{$row['kode_mapel']}'>{$row['nama_mapel']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="no_telp">No. Telepon</label>
                    <input type="text" id="no_telp" name="no_telp" class="form-control">
                </div>
                
                <div class="form-group" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                    <a href="index.php" class="btn btn-secondary" style="margin-left: 10px;">
                        <i class="fas fa-times"></i>