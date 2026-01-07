<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

// Ambil data mata pelajaran
$query = "SELECT * FROM mata_pelajaran ORDER BY kode_mapel";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Pelajaran - Sistem Rapor Sekolah</title>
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
            <h1><i class="fas fa-book-open"></i> Mata Pelajaran</h1>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>
        
        <?php
        if(isset($_GET['pesan'])) {
            $pesan = $_GET['pesan'];
            if($pesan == 'tambah') {
                echo '<div class="alert alert-success">Data mata pelajaran berhasil ditambahkan!</div>';
            } else if($pesan == 'edit') {
                echo '<div class="alert alert-success">Data mata pelajaran berhasil diubah!</div>';
            } else if($pesan == 'hapus') {
                echo '<div class="alert alert-success">Data mata pelajaran berhasil dihapus!</div>';
            }
        }
        ?>
        
        <div class="table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>Daftar Mata Pelajaran</h2>
                <a href="tambah.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Mata Pelajaran
                </a>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Mapel</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Kategori</th>
                        <th>KKM</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($result)) {
                        $kategori_badge = ($row['kategori'] == 'Umum') ? 'badge-success' : 'badge-warning';
                        echo "<tr>";
                        echo "<td>$no</td>";
                        echo "<td>{$row['kode_mapel']}</td>";
                        echo "<td>{$row['nama_mapel']}</td>";
                        echo "<td><span class='badge $kategori_badge'>{$row['kategori']}</span></td>";
                        echo "<td>{$row['kkm']}</td>";
                        echo "<td>
                                <a href='edit.php?kode_mapel={$row['kode_mapel']}' class='btn btn-warning' style='padding: 5px 10px;'>
                                    <i class='fas fa-edit'></i>
                                </a>
                                <a href='hapus.php?kode_mapel={$row['kode_mapel']}' class='btn btn-danger' style='padding: 5px 10px;' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>
                                    <i class='fas fa-trash'></i>
                                </a>
                              </td>";
                        echo "</tr>";
                        $no++;
                    }
                    
                    if(mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='6' style='text-align: center;'>Belum ada data mata pelajaran</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>