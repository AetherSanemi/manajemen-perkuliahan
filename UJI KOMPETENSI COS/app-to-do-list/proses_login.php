<?php 

session_start();
include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = mysqli_query($koneksi, "SELECT * FROM user WHERE email = '$email' AND password = '$password'");

$cek = mysqli_num_rows($sql);
	
	if ($cek > 0) {
		$_SESSION['email'] = $email;
		$_SESSION['status'] = 'login';
		echo "<script>

		alert('login berhasil');
		location.href='index.php';

		</script>";

	}else{
		echo "<script>

		alert('Email atau Password Salah');
		location.href='login.php';

		</script>";
	}


 ?>