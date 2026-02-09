<?php
session_start();
include 'koneksi.php';
$user_id = $_SESSION['user_id'];
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Catatan</title>

  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #f4f7fb, #eef2ff);
      font-size: .95rem;
    }

    .form-card {
      border-radius: 18px;
      border: none;
      background: rgba(255,255,255,.95);
      box-shadow: 0 15px 35px rgba(0,0,0,.12);
    }

    .form-header {
      background: linear-gradient(135deg, #4f46e5, #6366f1);
      color: #fff;
      border-radius: 18px 18px 0 0;
      padding: 18px;
    }

    .form-control,
    .form-select {
      border-radius: 10px;
    }

    textarea {
      resize: none;
    }

    footer {
      font-size: .8rem;
      color: #6b7280;
    }
  </style>
</head>

<body>

<div class="container py-4">

  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

      <div class="card form-card">

        <!-- HEADER + TOMBOL KEMBALI -->
        <div class="form-header d-flex justify-content-between align-items-center">
          <a href="catatan.php" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left"></i>
          </a>

          <div class="text-center flex-fill">
            <h5 class="mb-1">📝 Tambah Catatan Kuliah</h5>
            <small>Isi catatanmu dengan rapi dan jelas</small>
          </div>

          <!-- spacer agar judul tetap center -->
          <div style="width:38px"></div>
        </div>

        <div class="card-body p-4">
          <form method="POST" action="simpan_catatan.php">

            <!-- MATA KULIAH -->
            <div class="mb-3">
              <label class="form-label">
                <i class="bi bi-book"></i> Mata Kuliah
              </label>
              <select name="krs_id" class="form-select" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                <?php
                $q = mysqli_query($koneksi, "
                  SELECT krs.id, mata_kuliah.nama_matkul
                  FROM krs
                  JOIN mata_kuliah ON krs.matkul_id = mata_kuliah.id
                  WHERE krs.user_id = '$user_id'
                ");
                while ($m = mysqli_fetch_array($q)) {
                  echo "<option value='{$m['id']}'>{$m['nama_matkul']}</option>";
                }
                ?>
              </select>
            </div>

            <!-- JUDUL -->
            <div class="mb-3">
              <label class="form-label">
                <i class="bi bi-card-text"></i> Judul Catatan
              </label>
              <input type="text" name="judul" class="form-control"
                     required>
            </div>

            <!-- ISI -->
            <div class="mb-4">
              <label class="form-label">
                <i class="bi bi-pencil-square"></i> Isi Catatan
              </label>
              <textarea name="isi" rows="6" class="form-control"
                        placeholder="Tulis isi catatan di sini..."
                        required></textarea>
            </div>

            <div class="d-grid">
              <button class="btn btn-success btn-lg">
                <i class="bi bi-save"></i> Simpan Catatan
              </button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>

</div>

<footer class="text-center py-3">
  Open Mamba | Angkatan XIV | Uji Kompetensi COS
</footer>

</body>
</html>
