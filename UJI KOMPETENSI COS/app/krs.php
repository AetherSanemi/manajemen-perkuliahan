<?php
session_start();
include '../koneksi.php';
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Form KRS</title>
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<style>
  .matkul-item {
    cursor: pointer;
    transition: all .2s ease;
    background: #fff;
  }

  .matkul-item:hover {
    background: #f8f9fa;
    border-color: #0d6efd;
  }

  .matkul-item input:checked + span {
    font-weight: 600;
    color: #0d6efd;
  }
</style>

<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white text-center">
      <h5 class="mb-0">Form KRS Mahasiswa</h5>
    </div>

    <div class="card-body">
      <form method="POST" action="simpan_krs.php">

        <!-- PRODI -->
        <div class="mb-3">
          <label class="form-label">Program Studi</label>
          <select id="prodi" name="prodi" class="form-select" required>
            <option value="">-- Pilih Prodi --</option>
            <?php
            $prodi = mysqli_query($koneksi, "SELECT * FROM prodi");
            while ($p = mysqli_fetch_array($prodi)) {
              echo "<option value='$p[id]'>$p[nama_prodi]</option>";
            }
            ?>
          </select>
        </div>

        <!-- MATA KULIAH -->
        <label class="form-label fw-semibold">Daftar Mata Kuliah</label>
      <div id="matkul-area" class="border rounded p-3 bg-white">
        <span class="text-muted">Pilih program studi terlebih dahulu</span>
      </div>
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-success">
            Simpan KRS
          </button>
        </div>

      </form>
    </div>
  </div>
</div>

<script>
$('#prodi').change(function () {
  let prodi = $(this).val();

  if (prodi) {
    $.ajax({
      url: 'ajax/get_matkul.php',
      type: 'POST',
      data: { prodi: prodi },
      success: function (data) {
        $('#matkul-area').html(
            data
);

      }
    });
  } else {
    $('#matkul-area').html('Pilih prodi');
  }

  const hapusModal = document.getElementById('hapusModal');

hapusModal.addEventListener('show.bs.modal', function (event) {
  const button = event.relatedTarget;

  const krsId = button.getAttribute('data-id');
  const matkul = button.getAttribute('data-matkul');

  document.getElementById('krs_id').value = krsId;
  document.getElementById('nama_matkul').innerText = matkul;
});
});
</script>
</script>
<script src="../js/bootstrap.bundle.min.js"></script>

  <!-- FOOTER -->
    <footer class="text-center">
        <h6 class="mt-5">
            Open Mamba | Angkatan XIV | Uji Kompetensi COS | Aplikasi Manajemen Perkuliahan UNITAMA
        </h6>
    </footer>

</body>
</html>
