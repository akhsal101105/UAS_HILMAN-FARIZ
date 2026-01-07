<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

$nis = $_GET['nis'] ?? '';
$semester = $_GET['semester'] ?? 'Ganjil';
$tahun_ajaran = $_GET['tahun_ajaran'] ?? '2023/2024';

// Ambil data siswa
$query_siswa = "SELECT * FROM siswa WHERE nis = '$nis'";
$result_siswa = mysqli_query($conn, $query_siswa);
$siswa = mysqli_fetch_assoc($result_siswa);

// Ambil nilai siswa
$query_nilai = "SELECT n.*, mp.nama_mapel, mp.kkm 
                FROM nilai n 
                JOIN mata_pelajaran mp ON n.kode_mapel = mp.kode_mapel 
                WHERE n.nis = '$nis' AND n.semester = '$semester' AND n.tahun_ajaran = '$tahun_ajaran'";
$result_nilai = mysqli_query($conn, $query_nilai);

// Hitung rata-rata nilai
$total_nilai = 0;
$jumlah_mapel = 0;
$nilai_data = [];
while($row = mysqli_fetch_assoc($result_nilai)) {
    // Hitung nilai akhir
    $nilai_akhir = ($row['nilai_uh1'] * 0.1) + ($row['nilai_uh2'] * 0.1) + ($row['nilai_uts'] * 0.3) + ($row['nilai_uas'] * 0.5);
    $row['nilai_akhir'] = $nilai_akhir;
    
    // Tentukan predikat
    if ($nilai_akhir >= 90) {
        $predikat = 'A (Sangat Baik)';
    } else if ($nilai_akhir >= 80) {
        $predikat = 'B (Baik)';
    } else if ($nilai_akhir >= 70) {
        $predikat = 'C (Cukup)';
    } else if ($nilai_akhir >= 60) {
        $predikat = 'D (Kurang)';
    } else {
        $predikat = 'E (Sangat Kurang)';
    }
    $row['predikat'] = $predikat;
    
    $nilai_data[] = $row;
    $total_nilai += $nilai_akhir;
    $jumlah_mapel++;
}

$rata_rata = $jumlah_mapel > 0 ? $total_nilai / $jumlah_mapel : 0;

// Reset pointer untuk ditampilkan kembali
mysqli_data_seek($result_nilai, 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rapor - Sistem Rapor Sekolah</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            .rapor-container {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
            }
            body {
                background-color: white !important;
            }
        }
        
        .rapor-container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.1);
        }
        
        .rapor-header {
            text-align: center;
            border-bottom: 3px solid #3498db;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .rapor-title {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .rapor-subtitle {
            font-size: 18px;
            color: #3498db;
        }
        
        .siswa-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-item {
            margin-bottom: 10px;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 150px;
        }
        
        .nilai-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .nilai-table th, .nilai-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        
        .nilai-table th {
            background-color: #f8f9fa;
            color: #2c3e50;
        }
        
        .rata-rata {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 30px;
        }
        
        .ttd-section {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
        }
        
        .ttd-item {
            text-align: center;
            width: 200px;
        }
        
        .ttd-line {
            border-top: 1px solid #333;
            margin-top: 80px;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="rapor-container">
            <!-- Header Rapor -->
            <div class="rapor-header">
                <h1 class="rapor-title">LEGER NILAI DAN RAPOR SISWA</h1>
                <h2 class="rapor-subtitle">SEKOLAH MENENGAH ATAS NEGERI 1 CERDAS</h2>
                <p>Jl. Pendidikan No. 123, Kota Pintar - Telp. (021) 1234-5678</p>
                <p>Website: www.sman10palembang.sch.id | Email: info@sman10palembang.sch.id</p>
            </div>
            
            <!-- Info Siswa -->
            <div class="siswa-info">
                <div>
                    <div class="info-item">
                        <span class="info-label">Nama Siswa</span>: <?php echo $siswa['nama_siswa'] ?? '-'; ?>
                    </div>
                    <div class="info-item">
                        <span class="info-label">NIS</span>: <?php echo $siswa['nis'] ?? '-'; ?>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Kelas</span>: <?php echo $siswa['kelas'] ?? '-'; ?>
                    </div>
                </div>
                <div>
                    <div class="info-item">
                        <span class="info-label">Semester</span>: <?php echo $semester; ?>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tahun Ajaran</span>: <?php echo $tahun_ajaran; ?>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Wali Kelas</span>: Drs. Ahmad Sudrajat, M.Pd
                    </div>
                </div>
            </div>
            
            <!-- Tabel Nilai -->
            <table class="nilai-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Pelajaran</th>
                        <th>KKM</th>
                        <th>UH 1</th>
                        <th>UH 2</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                        <th>Predikat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($nilai_data)): ?>
                        <tr>
                            <td colspan="9" style="text-align: center;">Belum ada data nilai untuk semester ini</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; ?>
                        <?php foreach($nilai_data as $nilai): ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td style="text-align: left;"><?php echo $nilai['nama_mapel']; ?></td>
                                <td><?php echo $nilai['kkm']; ?></td>
                                <td><?php echo number_format($nilai['nilai_uh1'], 2); ?></td>
                                <td><?php echo number_format($nilai['nilai_uh2'], 2); ?></td>
                                <td><?php echo number_format($nilai['nilai_uts'], 2); ?></td>
                                <td><?php echo number_format($nilai['nilai_uas'], 2); ?></td>
                                <td><strong><?php echo number_format($nilai['nilai_akhir'], 2); ?></strong></td>
                                <td><?php echo $nilai['predikat']; ?></td>
                            </tr>
                            <?php $no++; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Rata-rata -->
            <div class="rata-rata">
                <p>Rata-rata Nilai: <strong><?php echo number_format($rata_rata, 2); ?></strong></p>
            </div>
            
            <!-- Keterangan -->
            <div style="margin-bottom: 30px;">
                <h3 style="color: #2c3e50; margin-bottom: 10px;">Keterangan Predikat:</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                    <div>A (90-100) = Sangat Baik</div>
                    <div>B (80-89) = Baik</div>
                    <div>C (70-79) = Cukup</div>
                    <div>D (60-69) = Kurang</div>
                    <div>E (0-59) = Sangat Kurang</div>
                </div>
            </div>
            
            <!-- TTD -->
            <div class="ttd-section">
                <div class="ttd-item">
                    <div class="ttd-line"></div>
                    <p>Wali Kelas</p>
                </div>
                <div class="ttd-item">
                    <div class="ttd-line"></div>
                    <p>Kepala Sekolah</p>
                </div>
                <div class="ttd-item">
                    <div class="ttd-line"></div>
                    <p>Orang Tua/Wali</p>
                </div>
            </div>
        </div>
        
        <!-- Tombol Cetak -->
        <div class="no-print" style="text-align: center; margin: 30px 0;">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Cetak Rapor
            </button>
            <a href="index.php" class="btn btn-secondary" style="margin-left: 10px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</body>
</html>