<?php
session_start();
include '../koneksi.php';

$email    = $_POST['email'];
$password = ($_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email' AND password='$password'");

if (mysqli_num_rows($query) > 0) {

    $data = mysqli_fetch_assoc($query);

    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $data['id'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['email'] = $data['email'];

    header("Location: ../index.php");
    exit;

} else {
    echo "<script>
        alert('Email atau password salah!');
        history.back();
    </script>";
}
