<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Akses ditolak");
}

if (!isset($_POST['krs_id'])) {
    die("ID tidak ditemukan");
}

$user_id = $_SESSION['user_id'];
$krs_id  = $_POST['krs_id'];

$query = "
    DELETE FROM krs WHERE id = '$krs_id'AND user_id = '$user_id'";

if (mysqli_query($koneksi, $query)) {

    if (mysqli_affected_rows($koneksi) > 0) {
        echo "<script>
            alert('Mata kuliah berhasil dihapus');
            window.location.href = 'tampil_krs.php';
        </script>";
    } else {
        echo "<script>
            alert('Data tidak ditemukan atau bukan milik anda');
            window.location.href = 'tampil_krs.php';
        </script>";
    }

} else {
    echo mysqli_error($koneksi);
}
?>
