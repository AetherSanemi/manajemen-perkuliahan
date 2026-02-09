<?php 
include ('koneksi.php');
$_SESSION = ['user_id'];

	$deskripsi = $_POST['deskripsi'];
	$id = $_POST['id'];

	$sql = "UPDATE tugas SET deskripsi = '$deskripsi' WHERE id = '$id' AND user_id = '$_SESSION[user_id]'";
	mysqli_query($koneksi,$sql);

	header('location:index.php');


 ?>