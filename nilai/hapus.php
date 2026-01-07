<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: ../login.php?error=2");
    exit();
}

include '../koneksi.php';

$id_nilai = $_GET['id_nilai'] ?? '';

if($id_nilai) {
    $query = "DELETE FROM nilai WHERE id_nilai = '$id_nilai'";
    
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