<?php
session_start();
include("koneksi.php");

if (!isset($_GET['id'])) {
    die("ID tugas tidak ditemukan");
}

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id']);

$sql = "
    UPDATE tugas 
    SET status = '0' 
    WHERE id = '$id' AND user_id = '$user_id'
";

if (!mysqli_query($koneksi, $sql)) {
    die(mysqli_error($koneksi));
}

header("Location: index.php");
exit;
?>
