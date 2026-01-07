<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

// Ambil data nilai dengan join
$query = "SELECT n.*, s.nama_siswa, s.kelas, mp.nama_mapel 
          FROM nilai n 
          JOIN siswa s ON n.nis = s.nis 
          JOIN mata_pelajaran mp ON n.kode_mapel = mp.kode_mapel 
          ORDER BY n.tahun_ajaran DESC, n.semester, s.nama_siswa";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai - Sistem Rapor Sekolah</title>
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
            <li><a href="index.php" class="active"><i class="fas fa-chart-line"></i> Data Nilai</a></li>
            <li><a href="../rapor/index.php"><i class="fas fa-print"></i> Cetak Rapor</a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1><i class="fas fa-chart-line"></i> Data Nilai Siswa</h1>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>
        
        <?php
        if(isset($_GET['pesan'])) {
            $pesan = $_GET['pesan'];
            if($pesan == 'tambah') {
                $nilai_akhir = $_GET['nilai_akhir'] ?? '';
                echo '<div class="alert alert-success">Data nilai berhasil ditambahkan!';
                if($nilai_akhir) {
                    echo ' Nilai akhir: ' . $nilai_akhir;
                }
                echo '</div>';
            } else if($pesan == 'edit') {
                echo '<div class="alert alert-success">Data nilai berhasil diubah!</div>';
            } else if($pesan == 'hapus') {
                echo '<div class="alert alert-success">Data nilai berhasil dihapus!</div>';
            }
        }
        ?>
        
        <div class="table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>Daftar Nilai Siswa</h2>
                <a href="tambah.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Input Nilai Baru
                </a>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>UH1</th>
                        <th>UH2</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                        <th>Semester</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($result)) {
                        // Hitung nilai akhir
                        $nilai_akhir = ($row['nilai_uh1'] * 0.1) + ($row['nilai_uh2'] * 0.1) + ($row['nilai_uts'] * 0.3) + ($row['nilai_uas'] * 0.5);
                        
                        // Tentukan warna predikat
                        $badge_class = '';
                        if ($nilai_akhir >= 90) $badge_class = 'badge-success';
                        else if ($nilai_akhir >= 80) $badge_class = 'badge-success';
                        else if ($nilai_akhir >= 70) $badge_class = 'badge-warning';
                        else if ($nilai_akhir >= 60) $badge_class = 'badge-warning';
                        else $badge_class = 'badge-danger';
                        
                        echo "<tr>";
                        echo "<td>$no</td>";
                        echo "<td>{$row['nama_siswa']}</td>";
                        echo "<td>{$row['kelas']}</td>";
                        echo "<td>{$row['nama_mapel']}</td>";
                        echo "<td>" . number_format($row['nilai_uh1'], 2) . "</td>";
                        echo "<td>" . number_format($row['nilai_uh2'], 2) . "</td>";
                        echo "<td>" . number_format($row['nilai_uts'], 2) . "</td>";
                        echo "<td>" . number_format($row['nilai_uas'], 2) . "</td>";
                        echo "<td><span class='badge $badge_class'>" . number_format($nilai_akhir, 2) . "</span></td>";
                        echo "<td>{$row['semester']}</td>";
                        echo "<td>
                                <a href='edit.php?id_nilai={$row['id_nilai']}' class='btn btn-warning' style='padding: 5px 10px;'>
                                    <i class='fas fa-edit'></i>
                                </a>
                                <a href='hapus.php?id_nilai={$row['id_nilai']}' class='btn btn-danger' style='padding: 5px 10px;' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>
                                    <i class='fas fa-trash'></i>
                                </a>
                              </td>";
                        echo "</tr>";
                        $no++;
                    }
                    
                    if(mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='11' style='text-align: center;'>Belum ada data nilai</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>