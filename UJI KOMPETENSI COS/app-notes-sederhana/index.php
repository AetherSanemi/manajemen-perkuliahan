<?php
session_start();
include 'koneksi.php';
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catatan Kuliah</title>

  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #f4f7fb, #eef2ff);
      font-size: .95rem;
    }

    .app-header {
      background: linear-gradient(135deg, #4f46e5, #6366f1);
      color: #fff;
      border-radius: 16px;
      padding: 20px;
      margin-bottom: 25px;
      box-shadow: 0 10px 25px rgba(0,0,0,.12);
    }

    .note-card {
      border-radius: 18px;
      border: none;
      background: rgba(255,255,255,.95);
      transition: .3s;
    }

    .note-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 30px rgba(0,0,0,.12);
    }

    .badge-matkul {
      background: #54728C;
      font-size: 1rem;
    }

    footer {
      font-size: .8rem;
      color: #6b7280;
    }
  </style>
</head>

<body>

<div class="container py-4">

  <!-- HEADER -->
  <div class="app-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h4 class="mb-1">📘 Catatan Kuliah</h4>
      <small><?= htmlspecialchars($username) ?></small>
    </div>

    <div class="d-flex gap-2">
      <a href="../index.php" class="btn btn-light btn-sm">
        <i class="bi bi-house"></i> Home
      </a>
      <a href="tambah_note.php" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle"></i> Catatan
      </a>
    </div>
  </div>

  <?php
  $q = mysqli_query($koneksi, "
    SELECT catatan.*, mata_kuliah.nama_matkul
    FROM catatan
    JOIN krs ON catatan.krs_id = krs.id
    JOIN mata_kuliah ON krs.matkul_id = mata_kuliah.id
    WHERE catatan.user_id = '$user_id'
    ORDER BY catatan.created_at DESC
  ");

  if (mysqli_num_rows($q) == 0) {
    echo "<div class='alert alert-info text-center rounded-4'>📭 Belum ada catatan</div>";
  }

  while ($c = mysqli_fetch_assoc($q)) {
  ?>

  <!-- CARD -->
  <div class="card note-card mb-4">
    <div class="card-body">

      <div class="d-flex justify-content-between align-items-start mb-2">
        <strong><?= htmlspecialchars($c['judul']) ?></strong>
        <span class="badge badge-matkul"><?= htmlspecialchars($c['nama_matkul']) ?></span>
      </div>

      <small class="text-muted">
        <i class="bi bi-clock"></i>
        <?= date('d M Y · H:i', strtotime($c['created_at'])) ?>
      </small>

      <hr>

      <p><?= nl2br(htmlspecialchars($c['isi'])) ?></p>

      <div class="text-end">
        <button
          class="btn btn-warning btn-sm"
          data-bs-toggle="modal"
          data-bs-target="#editModal"
          data-id="<?= $c['id'] ?>"
          data-judul="<?= htmlspecialchars($c['judul'], ENT_QUOTES) ?>"
          data-isi="<?= htmlspecialchars($c['isi'], ENT_QUOTES) ?>">
          <i class="bi bi-pencil"></i> Edit
        </button>

        <a href="hapus_note.php?id=<?= $c['id'] ?>"
           onclick="return confirm('Hapus catatan ini?')"
           class="btn btn-danger btn-sm">
          <i class="bi bi-trash"></i> Hapus
        </a>
      </div>

    </div>
  </div>

  <?php } ?>

</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content rounded-4">

      <form method="POST" action="update_catatan.php">

        <div class="modal-header bg-primary text-white rounded-top-4">
          <h5 class="modal-title">
            <i class="bi bi-pencil-square"></i> Edit Catatan
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id" id="edit-id">

          <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" id="edit-judul" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Isi Catatan</label>
            <textarea name="isi" id="edit-isi" rows="6" class="form-control" required></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Batal
          </button>
          <button class="btn btn-success">
            <i class="bi bi-save"></i> Simpan Perubahan
          </button>
        </div>

      </form>

    </div>
  </div>
</div>

<footer class="text-center py-3">
  Open Mamba | Angkatan XIV | Uji Kompetensi COS
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const editModal = document.getElementById('editModal');
editModal.addEventListener('show.bs.modal', function (event) {
  const button = event.relatedTarget;

  document.getElementById('edit-id').value = button.getAttribute('data-id');
  document.getElementById('edit-judul').value = button.getAttribute('data-judul');
  document.getElementById('edit-isi').value = button.getAttribute('data-isi');
});
</script>

</body>
</html>
