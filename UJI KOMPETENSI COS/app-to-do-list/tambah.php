<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['user_id'];
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tambah Tugas</title>

  <!-- WAJIB untuk responsive -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/responsive.css" rel="stylesheet">  
</head>

<body class="bg-light">

<div class="container-fluid mt-4 px-3">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

      <div class="card shadow-sm">
        <div class="card-header bg-success text-white text-center">
          <h5 class="mb-0">Tambah Tugas</h5>
        </div>

        <div class="card-body">
          <form method="POST" action="simpan.php">

            <!-- MATA KULIAH -->
            <div class="mb-3">
              <label class="form-label">Mata Kuliah</label>
              <select name="krs_id" class="form-select" required>
                <option value="">-- Pilih Mata Kuliah --</option>

                <?php
                $q = mysqli_query($koneksi, "
                  SELECT k.id AS krs_id, mk.nama_matkul
                  FROM krs k
                  JOIN mata_kuliah mk ON k.matkul_id = mk.id
                  WHERE k.user_id='$user_id'
                ");

                while ($m = mysqli_fetch_assoc($q)) {
                  echo "<option value='{$m['krs_id']}'>{$m['nama_matkul']}</option>";
                }
                ?>
              </select>
            </div>

            <!-- DESKRIPSI -->
            <div class="mb-3">
              <label class="form-label">Deskripsi Tugas</label>
              <input type="text" name="deskripsi" class="form-control" placeholder="Masukkan deskripsi tugas" required>
            </div>

            <!-- DEADLINE -->
            <div class="mb-3">
              <label class="form-label">Deadline</label>
              <input type="date" name="deadline" class="form-control" required>
            </div>

            <div class="d-grid">
              <button class="btn btn-success btn-lg">Simpan Tugas</button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="text-center mt-4 px-3">
  <small class="text-muted">
    Open Mamba | Angkatan XIV | Uji Kompetensi COS <br>
    Aplikasi Manajemen Perkuliahan Mahasiswa
  </small>
</footer>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
