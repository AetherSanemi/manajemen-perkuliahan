<?php
include("koneksi.php");

	$id = $_GET['id'];


	$id = intval($id);

	$sql = "DELETE FROM tugas WHERE id = $id";
	$query = mysqli_query($koneksi, $sql);
	header("Location: index.php"); 
?>
