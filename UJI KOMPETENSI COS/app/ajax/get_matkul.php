<?php
include 'koneksi.php';

$prodi = $_POST['prodi'];

$query = mysqli_query($koneksi, "
  SELECT * FROM mata_kuliah 
  WHERE prodi_id='$prodi'
  ORDER BY nama_matkul ASC
");

if (mysqli_num_rows($query) == 0) {
  echo "<div class='alert alert-warning py-2'>Tidak ada mata kuliah</div>";
  exit;
}

echo "<div class='row g-3'>";

$no = 1;

while ($m = mysqli_fetch_array($query)) {
  echo "
  <div class='col-md-6 col-lg-4'>
    <label class='w-100'>
      <div class='d-flex align-items-center gap-2 border rounded px-3 py-2 matkul-item'>
      <strong class='me-2'>{$no}.</strong>
        <input class='form-check-input mt-0'
               type='checkbox'
               name='matkul[]'
               value='{$m['id']}'>
        <span>{$m['nama_matkul']}</span>
      </div>
    </label>
  </div>
  ";

  $no++;
}

echo "</div>";
?>
