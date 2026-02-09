<?php
include("koneksi.php");

$id = $_GET['id'];
$sql = "UPDATE tugas SET status = '1' WHERE id = $id";
mysqli_query($koneksi, $sql);

header("Location: index.php");
exit;
?>
