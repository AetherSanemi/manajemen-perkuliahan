  <?php
  include '../koneksi.php';
  session_start();

  $user_id = $_SESSION['user_id'];

  $krs_id      = $_POST['krs_id'];
  $hari        = $_POST['hari'];
  $jam_mulai   = $_POST['jam_mulai'];
  $jam_selesai = $_POST['jam_selesai'];
  $dosen       = $_POST['dosen'];
  $ruangan     = $_POST['ruangan'];

  $jumlah = count($krs_id);

  for ($i = 0; $i < $jumlah; $i++) {

    // VALIDASI JAM PER JADWAL
    if ($jam_mulai[$i] >= $jam_selesai[$i]) {
      echo "<script>
        alert('Jam selesai harus lebih besar dari jam mulai (Jadwal ke-".($i+1).")');
        history.back();
      </script>";
      exit;
    }

    mysqli_query($koneksi, "
      INSERT INTO jadwal 
      (user_id, krs_id, hari, jam_mulai, jam_selesai, dosen, ruangan)
      VALUES (
        '$user_id',
        '{$krs_id[$i]}',
        '{$hari[$i]}',
        '{$jam_mulai[$i]}',
        '{$jam_selesai[$i]}',
        '{$dosen[$i]}',
        '{$ruangan[$i]}'
      )
    ");
  }

  header("Location: ../index.php");
  exit;
