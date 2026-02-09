<?php
include '../koneksi.php';
session_start();

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

mysqli_query($koneksi, "
  DELETE FROM jadwal 
  WHERE id='$id' AND user_id='$user_id'
");

header("Location: ../index.php#jadwal");
exit;
