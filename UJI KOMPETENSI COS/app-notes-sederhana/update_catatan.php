<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['user_id'];
$id    = $_POST['id'];
$judul = $_POST['judul'];
$isi   = $_POST['isi'];

mysqli_query($koneksi, "
  UPDATE catatan 
  SET judul='$judul', isi='$isi'
  WHERE id='$id' AND user_id='$user_id'
");

header("Location: index.php");
