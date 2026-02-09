<?php 
include '../koneksi.php';

$username = $_POST['username'];
$email    = $_POST['email'];
$password =  $_POST['password'];

mysqli_query($koneksi, "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')");

header("location:login.php");

$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('Email sudah terdaftar');window.location='register.php';</script>";
}

mysqli_query($koneksi, "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password',NOW())");

echo "<script>alert('Registrasi berhasil');window.location='login.php';</script>";







?>