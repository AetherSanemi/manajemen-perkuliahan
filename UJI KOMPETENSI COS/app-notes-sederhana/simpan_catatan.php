<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['user_id'];
$krs_id  = $_POST['krs_id'];
$judul   = $_POST['judul'];
$isi     = $_POST['isi'];

mysqli_query($koneksi, "
  INSERT INTO catatan (user_id, krs_id, judul, isi)
  VALUES ('$user_id', '$krs_id', '$judul', '$isi')
");

header("Location: index.php");
exit;
?>