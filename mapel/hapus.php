<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

$kode_mapel = $_GET['kode_mapel'] ?? '';

if($kode_mapel) {
    // Cek apakah mata pelajaran digunakan di tabel nilai
    $query_cek = "SELECT COUNT(*) as total FROM nilai WHERE kode_mapel = '$kode_mapel'";
    $result_cek = mysqli_query($conn, $query_cek);
    $row_cek = mysqli_fetch_assoc($result_cek);
    
    if($row_cek['total'] > 0) {
        header("Location: index.php?error=1");
        exit();
    }
    
    // Hapus data mata pelajaran
    $query = "DELETE FROM mata_pelajaran WHERE kode_mapel = '$kode_mapel'";
    
    if(mysqli_query($conn, $query)) {
        header("Location: index.php?pesan=hapus");
        exit();
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit();
}
?>