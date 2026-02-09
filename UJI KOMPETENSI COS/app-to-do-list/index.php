<?php
include 'koneksi.php';
include '../auth/auth_check.php';

$user_id  = $_SESSION['user_id'];
$username = $_SESSION['username'];

/* ================= UPDATE TUGAS ================= */
if (isset($_POST['update_tugas'])) {
    $id        = $_POST['id'];
    $krs_id    = $_POST['krs_id'];
    $deskripsi = $_POST['deskripsi'];
    $deadline  = $_POST['deadline'];

    mysqli_query($koneksi,"
        UPDATE tugas SET
            krs_id='$krs_id',
            deskripsi='$deskripsi',
            deadline='$deadline'
        WHERE id='$id' AND user_id='$user_id'
    ");

    echo "<script>
        alert('Tugas berhasil diperbarui');
        window.location='index.php';
    </script>";
    exit;
}

/* ================= RESET + BACKUP ================= */
if (isset($_POST['reset_tugas'])) {
    mysqli_query($koneksi,"INSERT INTO tugas_backup SELECT * FROM tugas");
    mysqli_query($koneksi,"TRUNCATE TABLE tugas");

    echo "<script>
        alert('Backup berhasil & semua tugas direset');
        window.location='index.php';
    </script>";
    exit;
}

date_default_timezone_set("Asia/Makassar");
$today = date("Y-m-d");
$no = 1;
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manajemen Tugas</title>

<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background:#f5f7fa; }
header {
  background: linear-gradient(135deg,#0d6efd,#6610f2);
  color:#fff;
  padding:2rem 1rem;
  border-radius:0 0 1rem 1rem;
}
.card {
  border:none;
  border-radius:1rem;
  box-shadow:0 4px 10px rgba(0,0,0,.08);
}
</style>
</head>

<body>

<header class="text-center">
  <h1><i class="bi bi-mortarboard"></i> Manajemen Tugas</h1>
  <h5 class="mt-3"><?= $username ?></h5>
</header>

<section class="mt-4">
<div class="container">
<div class="col-lg-10 offset-lg-1">

<!-- ================= ACTION ================= -->
<div class="d-flex justify-content-between mb-4">
  <div class="d-flex gap-2">
    <a href="tambah.php" class="btn btn-success">
      <i class="bi bi-plus-circle"></i> Tambah
    </a>
  </div>
  <a href="../index.php" class="btn btn-outline-danger">
    <i class="bi bi-house-door"></i> Home
  </a>
</div>

<!-- ================= LIST TUGAS ================= -->
<?php
$sql = "
  SELECT t.*, mk.nama_matkul
  FROM tugas t
  JOIN krs k ON t.krs_id = k.id
  JOIN mata_kuliah mk ON k.matkul_id = mk.id
  WHERE t.user_id='$user_id'
  ORDER BY t.deadline ASC
";
$q = mysqli_query($koneksi,$sql);

if (mysqli_num_rows($q) == 0) {
  echo "<div class='alert alert-info text-center'>Belum ada tugas</div>";
}

while ($data = mysqli_fetch_assoc($q)) :
    $deadline = $data['deadline'];
    $diff = (strtotime($deadline) - strtotime($today)) / 86400;
?>
<div class="card mb-3">
  <div class="card-body">

    <h6 class="fw-bold">
      <?= $no++ ?>.
      <?php
      if ($data['status'] == '1') {
        echo "<span class='text-success'>{$data['nama_matkul']} (Selesai)</span>";
      } elseif ($deadline < $today) {
        echo "<span class='text-danger'>{$data['nama_matkul']} (Terlambat)</span>";
      } elseif ($diff <= 3) {
        echo "<span class='text-warning'>{$data['nama_matkul']} (Deadline dekat)</span>";
      } else {
        echo "<span class='text-primary'>{$data['nama_matkul']} (Belum dikerjakan)</span>";
      }
      ?>
    </h6>

    <p class="text-muted mb-1">
      <i class="bi bi-calendar-event"></i>
      <?= date("d-m-Y",strtotime($deadline)) ?>
    </p>

    <p class="text-muted"><?= $data['deskripsi'] ?></p>

    <div class="d-flex gap-2">
      <?php if ($data['status'] == '0') { ?>
        <a href="selesai.php?id=<?= $data['id'] ?>" class="btn btn-success btn-sm">
          <i class="bi bi-check-circle"></i>
        </a>
      <?php } else { ?>
        <a href="batal.php?id=<?= $data['id'] ?>" class="btn btn-primary btn-sm">
          <i class="bi bi-arrow-counterclockwise"></i>
        </a>
      <?php } ?>

      <button class="btn btn-warning btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#edit<?= $data['id'] ?>">
        <i class="bi bi-pencil"></i>
      </button>

      <a href="hapus.php?id=<?= $data['id'] ?>"
         class="btn btn-danger btn-sm"
         onclick="return confirm('Hapus tugas ini?')">
        <i class="bi bi-trash"></i>
      </a>
    </div>
  </div>
</div>

<!-- ================= MODAL EDIT ================= -->
<div class="modal fade" id="edit<?= $data['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Edit Tugas</h5>
          <button type="button" class="btn-close btn-close-white"
                  data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id" value="<?= $data['id'] ?>">

          <div class="mb-3">
            <label class="form-label">Mata Kuliah</label>
            <select name="krs_id" class="form-select" required>
              <?php
              $mk2 = mysqli_query($koneksi,"
                SELECT k.id AS krs_id, mk.nama_matkul
                FROM krs k
                JOIN mata_kuliah mk ON k.matkul_id=mk.id
                WHERE k.user_id='$user_id'
              ");
              while ($m2 = mysqli_fetch_assoc($mk2)) {
                $sel = ($m2['krs_id']==$data['krs_id'])?'selected':'';
                echo "<option value='{$m2['krs_id']}' $sel>{$m2['nama_matkul']}</option>";
              }
              ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <input type="text" name="deskripsi"
                   class="form-control"
                   value="<?= $data['deskripsi'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Deadline</label>
            <input type="date" name="deadline"
                   class="form-control"
                   value="<?= $data['deadline'] ?>" required>
          </div>
        </div>

        <div class="modal-footer">
          <button name="update_tugas" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php endwhile; ?>

</div>
</div>
</section>

<footer class="text-center mt-5 mb-3 text-muted">
  Open Mamba | Angkatan XIV | Uji Kompetensi COS
</footer>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
