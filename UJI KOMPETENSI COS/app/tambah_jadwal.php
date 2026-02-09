<?php
include '../koneksi.php';
session_start();
$user_id = $_SESSION['user_id'];
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tambah Jadwal</title>
  <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">

<div class="card shadow border-0">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0">Jumlah Jadwal</h5>
  </div>
  <div class="card-body">

    <form method="post">
      <div class="mb-3">
        <label>Jumlah Jadwal yang Ingin Ditambahkan</label>
        <input type="number" name="jumlah" min="1" max="10" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Lanjut</button>
    </form>

  </div>
</div>

<?php if (isset($_POST['jumlah'])): ?>
<?php $jumlah = (int) $_POST['jumlah']; ?>

<div class="card shadow border-0 mt-4">
  <div class="card-header bg-success text-white">
    <h5 class="mb-0">Form Jadwal Kuliah</h5>
  </div>
  <div class="card-body">

<form method="post" action="simpan_jadwal.php">

<input type="hidden" name="jumlah" value="<?= $jumlah ?>">

<?php for ($i = 1; $i <= $jumlah; $i++): ?>
<hr>
<h6 class="fw-bold">Jadwal <?= $i ?></h6>

<div class="mb-3">
  <label>Mata Kuliah</label>
  <select name="krs_id[]" class="form-select" required>
    <?php
    $q = mysqli_query($koneksi,"
      SELECT krs.id, mata_kuliah.nama_matkul
      FROM krs
      JOIN mata_kuliah ON krs.matkul_id = mata_kuliah.id
      WHERE krs.user_id = '$user_id'
    ");
    while ($m = mysqli_fetch_assoc($q)) {
      echo "<option value='{$m['id']}'>{$m['nama_matkul']}</option>";
    }
    ?>
  </select>
</div>

<div class="mb-3">
  <label>Hari</label>
  <select name="hari[]" class="form-select" required>
    <option>Senin</option>
    <option>Selasa</option>
    <option>Rabu</option>
    <option>Kamis</option>
    <option>Jumat</option>
    <option>Sabtu</option>
  </select>
</div>

<div class="row mb-3">
  <div class="col">
    <label>Jam Mulai</label>
    <input type="time" name="jam_mulai[]" class="form-control" required>
  </div>
  <div class="col">
    <label>Jam Selesai</label>
    <input type="time" name="jam_selesai[]" class="form-control" required>
  </div>
</div>

<div class="mb-3">
  <label>Dosen</label>
  <input type="text" name="dosen[]" class="form-control" required>
</div>

<div class="mb-3">
  <label>Ruangan</label>
  <input type="text" name="ruangan[]" class="form-control" required>
</div>

<?php endfor; ?>

<button class="btn btn-success w-100">Simpan Semua Jadwal</button>
</form>

</div>
</div>
<?php endif; ?>
  