<?php
include 'koneksi.php';
session_start();

$user_id   = $_SESSION['user_id'];
$krs_id    = $_POST['krs_id'];
$deskripsi = $_POST['deskripsi'];
$deadline  = $_POST['deadline'];

// Ambil nama matkul untuk dijadikan judul
$q = mysqli_query($koneksi, "
    SELECT mk.nama_matkul 
    FROM krs k
    JOIN mata_kuliah mk ON k.matkul_id = mk.id
    WHERE k.id='$krs_id'
");

$data = mysqli_fetch_assoc($q);
$judul = $data['nama_matkul'];

$sql = "INSERT INTO tugas (user_id, krs_id, judul, deskripsi, deadline, status)
        VALUES ('$user_id', '$krs_id', '$judul', '$deskripsi', '$deadline','0')";

mysqli_query($koneksi, $sql);

header("Location: index.php");
exit;
?>