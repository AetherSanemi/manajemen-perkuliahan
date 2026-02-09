<?php
session_start();
include "koneksi.php";

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

/* ambil data tugas + relasi */
$sql = "
  SELECT 
    t.id,
    t.krs_id,
    t.deskripsi,
    t.deadline,
    mk.nama_matkul
  FROM tugas t
  JOIN krs k ON t.krs_id = k.id
  JOIN mata_kuliah mk ON k.matkul_id = mk.id
  WHERE t.id='$id' AND t.user_id='$user_id'
";

$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($query);

if (!$data) {
  echo "Data tidak ditemukan";
  exit;
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Edit Tugas</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <style>
  /* RESET perilaku bootstrap container */
  .container {
    width: 100%;
    max-width: 100% !important;
  }

  /* Card center + ukuran aman */
  .card {
    max-width: 420px;
    margin: auto;
  }

  /* HP kecil */
  @media (max-width: 576px) {
    body {
      padding: 0;
    }

    .container {
      margin-top: 20px !important;
      padding-left: 10px;
      padding-right: 10px;
    }

    .card {
      max-width: 100%;
      border-radius: 12px;
    }

    .card-header h5 {
      font-size: 16px;
    }

    .form-label {
      font-size: 14px;
    }

    .form-control,
    .form-select {
      font-size: 14px;
      padding: 10px;
    }

    .btn {
      padding: 10px;
      font-size: 14px;
    }
  }

  /* Tablet */
  @media (min-width: 577px) and (max-width: 768px) {
    .card {
      max-width: 480px;
    }
  }

  /* Desktop */
  @media (min-width: 992px) {
    .card {
      max-width: 500px;
    }
  }
</style>


</head>

<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white text-center">
      <h5>Edit Tugas</h5>
    </div>

    <div class="card-body">
      <form method="POST">

        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <!-- MATA KULIAH -->
        <div class="mb-3">
          <label class="form-label">Mata Kuliah</label>
          <select name="krs_id" class="form-select" required>

            <?php
            $mk = mysqli_query($koneksi, "
              SELECT 
                k.id AS krs_id,
                mk.nama_matkul
              FROM krs k
              JOIN mata_kuliah mk ON k.matkul_id = mk.id
              WHERE k.user_id='$user_id'
            ");

            while ($m = mysqli_fetch_assoc($mk)) {
              $selected = ($m['krs_id'] == $data['krs_id']) ? 'selected' : '';
              echo "<option value='{$m['krs_id']}' $selected>
                      {$m['nama_matkul']}
                    </option>";
            }
            ?>
          </select>
        </div>

        <!-- DESKRIPSI -->
        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <input type="text" name="deskripsi" class="form-control"
                 value="<?= $data['deskripsi']; ?>" required>
        </div>

        <!-- DEADLINE -->
        <div class="mb-3">
          <label class="form-label">Deadline</label>
          <input type="date" name="deadline" class="form-control"
                 value="<?= $data['deadline']; ?>" required>
        </div>

        <div class="d-grid">
          <button name="update" class="btn btn-primary">Update</button>
          <a href="index.php" class="btn btn-secondary mt-2">Kembali</a>
        </div>

      </form>
    </div>
  </div>
</div>
</body>
</html>

<?php
/* PROSES UPDATE */
if (isset($_POST['update'])) {

  $krs_id    = $_POST['krs_id'];
  $deskripsi = $_POST['deskripsi'];
  $deadline  = $_POST['deadline'];

  $id = $_POST['id'];

$sql = "
  UPDATE tugas SET
    krs_id = '$krs_id',
    deskripsi = '$deskripsi',
    deadline = '$deadline'
  WHERE id='$id' AND user_id='$user_id'
";


  if (mysqli_query($koneksi, $sql)) {
    echo "<script>
      alert('Data berhasil diperbarui');
      window.location='index.php';
    </script>";
  } else {
    echo mysqli_error($koneksi);
  }
}
?>
