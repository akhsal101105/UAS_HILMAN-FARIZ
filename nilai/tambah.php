<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

// Ambil data siswa dan mata pelajaran untuk dropdown
$query_siswa = "SELECT * FROM siswa ORDER BY nama_siswa";
$result_siswa = mysqli_query($conn, $query_siswa);

$query_mapel = "SELECT * FROM mata_pelajaran ORDER BY nama_mapel";
$result_mapel = mysqli_query($conn, $query_mapel);

// Proses tambah data nilai dengan perhitungan
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $kode_mapel = mysqli_real_escape_string($conn, $_POST['kode_mapel']);
    $nilai_uh1 = mysqli_real_escape_string($conn, $_POST['nilai_uh1']);
    $nilai_uh2 = mysqli_real_escape_string($conn, $_POST['nilai_uh2']);
    $nilai_uts = mysqli_real_escape_string($conn, $_POST['nilai_uts']);
    $nilai_uas = mysqli_real_escape_string($conn, $_POST['nilai_uas']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $tahun_ajaran = mysqli_real_escape_string($conn, $_POST['tahun_ajaran']);
    
    // Perhitungan nilai akhir (contoh: bobot UH 20%, UTS 30%, UAS 50%)
    $nilai_akhir = ($nilai_uh1 * 0.1) + ($nilai_uh2 * 0.1) + ($nilai_uts * 0.3) + ($nilai_uas * 0.5);
    
    $query = "INSERT INTO nilai (nis, kode_mapel, nilai_uh1, nilai_uh2, nilai_uts, nilai_uas, semester, tahun_ajaran) 
              VALUES ('$nis', '$kode_mapel', '$nilai_uh1', '$nilai_uh2', '$nilai_uts', '$nilai_uas', '$semester', '$tahun_ajaran')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: index.php?pesan=tambah&nilai_akhir=" . number_format($nilai_akhir, 2));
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
    <title>Input Nilai - Sistem Rapor Sekolah</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        function hitungNilaiAkhir() {
            const uh1 = parseFloat(document.getElementById('nilai_uh1').value) || 0;
            const uh2 = parseFloat(document.getElementById('nilai_uh2').value) || 0;
            const uts = parseFloat(document.getElementById('nilai_uts').value) || 0;
            const uas = parseFloat(document.getElementById('nilai_uas').value) || 0;
            
            // Perhitungan nilai akhir dengan bobot
            // UH1: 10%, UH2: 10%, UTS: 30%, UAS: 50%
            const nilaiAkhir = (uh1 * 0.1) + (uh2 * 0.1) + (uts * 0.3) + (uas * 0.5);
            
            document.getElementById('nilai_akhir').value = nilaiAkhir.toFixed(2);
            
            // Tentukan predikat
            let predikat = '';
            if (nilaiAkhir >= 90) {
                predikat = 'A (Sangat Baik)';
            } else if (nilaiAkhir >= 80) {
                predikat = 'B (Baik)';
            } else if (nilaiAkhir >= 70) {
                predikat = 'C (Cukup)';
            } else if (nilaiAkhir >= 60) {
                predikat = 'D (Kurang)';
            } else {
                predikat = 'E (Sangat Kurang)';
            }
            
            document.getElementById('predikat').value = predikat;
        }
    </script>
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
            <li><a href="index.php" class="active"><i class="fas fa-chart-line"></i> Input Nilai</a></li>
            <li><a href="../rapor/index.php"><i class="fas fa-print"></i> Cetak Rapor</a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1><i class="fas fa-edit"></i> Input Nilai Siswa</h1>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>
        
        <div class="form-container" style="max-width: 900px;">
            <h2 class="form-title">Form Input Nilai</h2>
            
            <?php
            if(isset($error)) {
                echo '<div class="alert alert-danger">' . $error . '</div>';
            }
            ?>
            
            <form method="POST" action="">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="nis">Siswa</label>
                        <select id="nis" name="nis" class="form-control" required>
                            <option value="">Pilih Siswa</option>
                            <?php
                            while($row = mysqli_fetch_assoc($result_siswa)) {
                                echo "<option value='{$row['nis']}'>{$row['nis']} - {$row['nama_siswa']} - {$row['kelas']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="kode_mapel">Mata Pelajaran</label>
                        <select id="kode_mapel" name="kode_mapel" class="form-control" required>
                            <option value="">Pilih Mata Pelajaran</option>
                            <?php
                            // Reset pointer result
                            mysqli_data_seek($result_mapel, 0);
                            while($row = mysqli_fetch_assoc($result_mapel)) {
                                echo "<option value='{$row['kode_mapel']}'>{$row['kode_mapel']} - {$row['nama_mapel']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <h3 style="margin: 30px 0 20px 0; color: #2c3e50;">Nilai</h3>
                
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
                    <div class="form-group">
                        <label for="nilai_uh1">UH 1</label>
                        <input type="number" id="nilai_uh1" name="nilai_uh1" class="form-control" min="0" max="100" step="0.01" oninput="hitungNilaiAkhir()" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nilai_uh2">UH 2</label>
                        <input type="number" id="nilai_uh2" name="nilai_uh2" class="form-control" min="0" max="100" step="0.01" oninput="hitungNilaiAkhir()" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nilai_uts">UTS</label>
                        <input type="number" id="nilai_uts" name="nilai_uts" class="form-control" min="0" max="100" step="0.01" oninput="hitungNilaiAkhir()" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nilai_uas">UAS</label>
                        <input type="number" id="nilai_uas" name="nilai_uas" class="form-control" min="0" max="100" step="0.01" oninput="hitungNilaiAkhir()" required>
                    </div>
                </div>
                
                <h3 style="margin: 30px 0 20px 0; color: #2c3e50;">Hasil Perhitungan</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="nilai_akhir">Nilai Akhir</label>
                        <input type="text" id="nilai_akhir" class="form-control" readonly style="background-color: #f8f9fa; font-weight: bold;">
                    </div>
                    
                    <div class="form-group">
                        <label for="predikat">Predikat</label>
                        <input type="text" id="predikat" class="form-control" readonly style="background-color: #f8f9fa; font-weight: bold;">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <select id="semester" name="semester" class="form-control" required>
                            <option value="">Pilih Semester</option>
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="tahun_ajaran">Tahun Ajaran</label>
                        <input type="text" id="tahun_ajaran" name="tahun_ajaran" class="form-control" value="2023/2024" required>
                    </div>
                </div>
                
                <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;">
                    <p style="margin: 0; color: #666;"><strong>Rumus Perhitungan:</strong> Nilai Akhir = (UH1 × 10%) + (UH2 × 10%) + (UTS × 30%) + (UAS × 50%)</p>
                </div>
                
                <div class="form-group" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Nilai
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