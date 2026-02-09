<?php
include '../koneksi.php';
session_start();

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$query = mysqli_query($koneksi, "
  SELECT 
    krs.id AS krs_id,
    prodi.nama_prodi,
    mata_kuliah.nama_matkul
    FROM krs
    JOIN mata_kuliah ON krs.matkul_id = mata_kuliah.id
    JOIN prodi ON mata_kuliah.prodi_id = prodi.id
    WHERE krs.user_id = '$user_id'
");

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Data KRS</title>
  <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

  <div class="card shadow-lg border-0">
    
    <div class="card-header bg-light text-white d-flex justify-content-between align-items-center">
      <h5 class="mt-3 text-dark">KRS | <?= $username ?></h5>
      <a href="../index.php" class="btn btn-dark btn-sm">
        🏠 Home
      </a>
    </div>

    <div class="card-body">

      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th style="width: 60px;">No</th>
              <th>Program Studi</th>
              <th>Mata Kuliah</th>
              <th style="width: 120px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
              <td class="text-center"><?= $no++ ?></td>
              <td><?= $row['nama_prodi'] ?></td>
              <td><?= $row['nama_matkul'] ?></td>
              <td class="text-center">
                <button 
                  class="btn btn-danger btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#hapusModal"
                  data-id="<?= $row['krs_id'] ?>"
                  data-matkul="<?= $row['nama_matkul'] ?>"
                >
                  Hapus
                </button>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>

</div>
<!-- MODAL HAPUS -->
<div class="modal fade" id="hapusModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="hapus_krs.php" method="POST">
        <div class="modal-body">
          <input type="hidden" name="krs_id" id="krs_id">

          <p>
            Yakin ingin menghapus mata kuliah:
            <strong id="nama_matkul"></strong> ?
          </p>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Batal
          </button>
          <button type="submit" class="btn btn-danger">
            Ya, Hapus
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

</body>
<script>
var hapusModal = document.getElementById('hapusModal');

hapusModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;

    var krsId = button.getAttribute('data-id');
    var matkul = button.getAttribute('data-matkul');

    document.getElementById('krs_id').value = krsId;
    document.getElementById('nama_matkul').textContent = matkul;
});
</script>
 
<script src="../js/bootstrap.bundle.min.js"></script>
  <!-- FOOTER -->
    <footer class="text-center">
        <h6 class="mt-5">
            Open Mamba | Angkatan XIV | Uji Kompetensi COS | Aplikasi Manajemen Perkuliahan UNITAMA
        </h6>
    </footer>

</html> 