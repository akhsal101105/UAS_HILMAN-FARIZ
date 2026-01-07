<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

$nis = $_GET['nis'] ?? '';

if($nis) {
    // Hapus data nilai terkait siswa terlebih dahulu (karena ada foreign key constraint)
    $query_hapus_nilai = "DELETE FROM nilai WHERE nis = '$nis'";
    mysqli_query($conn, $query_hapus_nilai);
    
    // Hapus data siswa
    $query = "DELETE FROM siswa WHERE nis = '$nis'";
    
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