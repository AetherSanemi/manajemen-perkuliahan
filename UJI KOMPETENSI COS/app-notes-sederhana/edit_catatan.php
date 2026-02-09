<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

$q = mysqli_query($koneksi, "
  SELECT catatan.*, mata_kuliah.nama_matkul
  FROM catatan
  JOIN krs ON catatan.krs_id = krs.id
  JOIN mata_kuliah ON krs.matkul_id = mata_kuliah.id
  WHERE catatan.id='$id' AND catatan.user_id='$user_id'
");

$data = mysqli_fetch_array($q);

if (!$data) {
  echo "<script>alert('Catatan tidak ditemukan');location='catatan.php';</script>";
  exit;
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Edit Catatan</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">

  <div class="card shadow">
    <div class="card-header bg-warning text-dark text-center">
      <h5 class="mb-0">Edit Catatan</h5>
    </div>

    <div class="card-body">
      <form method="POST" action="update_catatan.php">

        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <!-- MATA KULIAH (READ ONLY) -->
        <div class="mb-3">
          <label class="form-label">Mata Kuliah</label>
          <input type="text" class="form-control" 
                 value="<?= $data['nama_matkul'] ?>" readonly>
        </div>

        <!-- JUDUL -->
        <div class="mb-3">
          <label class="form-label">Judul Catatan</label>
          <input type="text" name="judul" class="form-control"
                 value="<?= htmlspecialchars($data['judul']) ?>" required>
        </div>

        <!-- ISI -->
        <div class="mb-3">
          <label class="form-label">Isi Catatan</label>
          <textarea name="isi" rows="6" class="form-control" required><?= htmlspecialchars($data['isi']) ?></textarea>
        </div>

        <div class="d-flex justify-content-between">
          <a href="index.php" class="btn btn-secondary">Kembali</a>
          <button class="btn btn-success">Update Catatan</button>
        </div>

      </form>
    </div>
  </div>

</div>

  <!-- FOOTER -->
    <footer class="text-center">
        <h6 class="mt-5">
            Open Mamba | Angkatan XIV | Uji Kompetensi COS | Aplikasi Manajemen Perkuliahan UNITAMA
        </h6>
    </footer>
</body>
</html>
