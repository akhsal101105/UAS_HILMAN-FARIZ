<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

$nip = $_GET['nip'] ?? '';

if($nip) {
    $query = "DELETE FROM guru WHERE nip = '$nip'";
    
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