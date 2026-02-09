<?php
include '../koneksi.php';

$id          = $_POST['id'];
$hari        = $_POST['hari'];
$jam_mulai   = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];
$dosen       = $_POST['dosen'];
$ruangan     = $_POST['ruangan'];

mysqli_query($koneksi, "
UPDATE jadwal SET
  hari='$hari',
  jam_mulai='$jam_mulai',
  jam_selesai='$jam_selesai',
  dosen='$dosen',
  ruangan='$ruangan'
WHERE id='$id'
");

header("Location: ../index.php");
