<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

mysqli_query($koneksi, "
  DELETE FROM catatan 
  WHERE id='$id' AND user_id='$user_id'
");

header("Location:index.php");
exit;
?>