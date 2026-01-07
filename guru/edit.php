<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

$nip = $_GET['nip'] ?? '';

// Ambil data guru berdasarkan NIP
$query = "SELECT * FROM guru WHERE nip = '$nip'";
$result = mysqli_query($conn, $query);
$guru = mysqli_fetch_assoc($result);

if(!$guru) {
    header("Location: index.php");
    exit();
}

// Ambil data mata pelajaran untuk dropdown
$query_mapel = "SELECT * FROM mata_pelajaran ORDER BY nama_mapel";
$result_mapel = mysqli_query($conn, $query_mapel);

// Proses update data
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama_guru = mysqli_real_escape_string($conn, $_POST['nama_guru']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $mapel_diampu = mysqli_real_escape_string($conn, $_POST['mapel_diampu']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    
    $query = "UPDATE guru SET 
              nama_guru = '$nama_guru',
              jenis_kelamin = '$jenis_kelamin',
              mapel_diampu = '$mapel_diampu',
              no_telp = '$no_telp'
              WHERE nip = '$nip'";
    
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
    <title>Edit Guru - Sistem Rapor Sekolah</title>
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
            <h1><i class="fas fa-edit"></i> Edit Data Guru</h1>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
            </div>
        </div>
        
        <div class="form-container" style="max-width: 600px;">
            <h2 class="form-title">Form Edit Guru</h2>
            
            <?php
            if(isset($error)) {
                echo '<div class="alert alert-danger">' . $error . '</div>';
            }
            ?>
            
            <form method="POST" action="">
                <input type="hidden" name="nip" value="<?php echo $guru['nip']; ?>">
                
                <div class="form-group">
                    <label for="nip">NIP (Nomor Induk Pegawai)</label>
                    <input type="text" id="nip" class="form-control" value="<?php echo $guru['nip']; ?>" disabled>
                    <small style="color: #777;">NIP tidak dapat diubah</small>
                </div>
                
                <div class="form-group">
                    <label for="nama_guru">Nama Lengkap Guru</label>
                    <input type="text" id="nama_guru" name="nama_guru" class="form-control" value="<?php echo $guru['nama_guru']; ?>" required>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                            <option value="L" <?php echo $guru['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?php echo $guru['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="mapel_diampu">Mata Pelajaran yang Diampu</label>
                        <select id="mapel_diampu" name="mapel_diampu" class="form-control">
                            <option value="">Pilih Mata Pelajaran (opsional)</option>
                            <?php
                            while($row = mysqli_fetch_assoc($result_mapel)) {
                                $selected = ($row['kode_mapel'] == $guru['mapel_diampu']) ? 'selected' : '';
                                echo "<option value='{$row['kode_mapel']}' $selected>{$row['nama_mapel']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="no_telp">No. Telepon</label>
                    <input type="text" id="no_telp" name="no_telp" class="form-control" value="<?php echo $guru['no_telp']; ?>">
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