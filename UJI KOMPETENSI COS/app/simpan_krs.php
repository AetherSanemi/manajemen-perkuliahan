<?php
include '../koneksi.php';
session_start();

$user_id = $_SESSION['user_id'];
$matkul  = $_POST['matkul']; // ini ARRAY

foreach ($matkul as $matkul_id) {

    // CEK DUPLIKAT
    $cek = mysqli_query($koneksi, "
        SELECT * FROM krs
        WHERE user_id = '$user_id'
        AND matkul_id = '$matkul_id'
    ");

    if (mysqli_num_rows($cek) == 0) {
        mysqli_query($koneksi, "
            INSERT INTO krs (user_id, matkul_id)
            VALUES ('$user_id', '$matkul_id')
        ");
    }
}

header("Location: tampil_krs.php");
exit;
?>
