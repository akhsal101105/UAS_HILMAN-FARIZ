<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

// Ambil data guru dengan nama mapel yang diampu
$query = "SELECT g.*, mp.nama_mapel 
          FROM guru g 
          LEFT JOIN mata_pelajaran mp ON g.mapel_diampu = mp.kode_mapel 
          ORDER BY g.nama_guru";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - Sistem Rapor Sekolah</title>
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
            <h1><i class="fas fa-user-tie"></i> Data Guru</h1>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>
        
        <?php
        if(isset($_GET['pesan'])) {
            $pesan = $_GET['pesan'];
            if($pesan == 'tambah') {
                echo '<div class="alert alert-success">Data guru berhasil ditambahkan!</div>';
            } else if($pesan == 'edit') {
                echo '<div class="alert alert-success">Data guru berhasil diubah!</div>';
            } else if($pesan == 'hapus') {
                echo '<div class="alert alert-success">Data guru berhasil dihapus!</div>';
            }
        }
        ?>
        
        <div class="table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>Daftar Guru</h2>
                <a href="tambah.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Guru
                </a>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Jenis Kelamin</th>
                        <th>Mapel Diampu</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($result)) {
                        $jenis_kelamin = ($row['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan';
                        
                        // FIX: Menggunakan ternary operator bukan null coalescing ??
                        $nama_mapel = isset($row['nama_mapel']) && !empty($row['nama_mapel']) ? $row['nama_mapel'] : '-';
                        $no_telp = isset($row['no_telp']) && !empty($row['no_telp']) ? $row['no_telp'] : '-';
                        
                        echo "<tr>";
                        echo "<td>$no</td>";
                        echo "<td>{$row['nip']}</td>";
                        echo "<td>{$row['nama_guru']}</td>";
                        echo "<td>$jenis_kelamin</td>";
                        echo "<td>$nama_mapel</td>";
                        echo "<td>$no_telp</td>";
                        echo "<td>
                                <a href='edit.php?nip={$row['nip']}' class='btn btn-warning' style='padding: 5px 10px;'>
                                    <i class='fas fa-edit'></i>
                                </a>
                                <a href='hapus.php?nip={$row['nip']}' class='btn btn-danger' style='padding: 5px 10px;' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>
                                    <i class='fas fa-trash'></i>
                                </a>
                              </td>";
                        echo "</tr>";
                        $no++;
                    }
                    
                    if(mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='7' style='text-align: center;'>Belum ada data guru</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>