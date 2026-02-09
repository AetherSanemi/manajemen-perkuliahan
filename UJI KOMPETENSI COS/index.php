    <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'koneksi.php';
include 'auth/auth_check.php';
    /* ===================== QUERY DATA ===================== */

    $user_id = $_SESSION['user_id'];

    $sqlTugas = "
    SELECT 
        t.*,
        mk.nama_matkul
    FROM tugas t
    JOIN krs k ON t.krs_id = k.id
    JOIN mata_kuliah mk ON k.matkul_id = mk.id
    WHERE t.user_id = '$user_id'
    ORDER BY t.deadline ASC
    ";
    $qTugas = mysqli_query($koneksi, $sqlTugas);

    $qTugas     = mysqli_query($koneksi, $sqlTugas);
    $totalTugas = mysqli_num_rows($qTugas);
    $selesai    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tugas WHERE user_id = '$user_id' AND status = '1'"));
    $belum      = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tugas WHERE user_id = '$user_id' AND status = '0'"));

    // Catatan
    $qNotes = mysqli_query($koneksi, "SELECT * FROM catatan WHERE user_id = '$user_id'  ORDER BY created_at DESC");

    // Jadwal
    $sqlJadwal = "
SELECT 
    j.id,  -- PENTING buat edit & hapus
    j.hari,
    CONCAT(
        TIME_FORMAT(j.jam_mulai, '%H:%i'),
        ' - ',
        TIME_FORMAT(j.jam_selesai, '%H:%i')
    ) AS jam,
    mk.nama_matkul AS mata_kuliah,
    j.dosen,
    j.ruangan
FROM jadwal j
JOIN krs k ON j.krs_id = k.id
JOIN mata_kuliah mk ON k.matkul_id = mk.id
WHERE j.user_id = '$user_id'
ORDER BY FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')
";


$qJadwal = mysqli_query($koneksi, $sqlJadwal);


    // Hari sekarang (Indonesia)
    $hariSekarang = [
        "Sunday"    => "Minggu",
        "Monday"    => "Senin",
        "Tuesday"   => "Selasa",
        "Wednesday" => "Rabu",
        "Thursday"  => "Kamis",
        "Friday"    => "Jumat",
        "Saturday"  => "Sabtu"
    ][date("l")];
    ?>

    <!doctype html>
    <html lang="id">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="responsive.css">    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    

    <style>
    /* ===================== GLOBAL ===================== */
    body {
        background: #f5f7fa;
    }

    /* ===================== SIDEBAR ===================== */
    .sidebar {
        position: fixed;
        width: 240px;
        height: 100vh;
        padding-top: 60px;
        background: #0d6efd;
        color: #fff;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        color: #fff;
        text-decoration: none;
    }

    .sidebar a:hover {
        background: #fff;
        color: #0d6efd;
        border-radius: 8px;
        transition: .3s;
    }

    /* ===================== CONTENT ===================== */
    .content {
        margin-left: 240px;
        padding: 20px;
    }

    /* ===================== TOPBAR ===================== */
    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 6px rgba(0,0,0,.1);
    }

    /* ===================== CARD ===================== */
    .card-stat {
        border: none;
        border-radius: 16px;
        padding: 20px;
        color: #fff;
    }

    .card-task {
        border-radius: 16px;
        transition: .3s;
    }

    .card-task:hover {
        transform: translateY(-4px);
    }

    
    </style>
    </head>

    <body>
    <div class="offcanvas offcanvas-start" id="sidebarMobile">
        <div class="offcanvas-header bg-primary text-white">
            <h5 class="offcanvas-title">
                <i class="bi bi-grid-fill"></i> Dashboard
            </h5>
            <button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body p-0">

            <a href="#" class="d-block p-3 text-decoration-none">
                <i class="bi bi-house"></i> Home
            </a>
            <a href="app-to-do-list/index.php" class="d-block p-3 text-decoration-none">
                <i class="bi bi-list-check"></i> Tugas
            </a>

            <a href="app-notes-sederhana/index.php" class="d-block p-3 text-decoration-none">
                <i class="bi bi-journal-text"></i> Catatan
            </a>

            <a href="app/krs.php" class="d-block p-3 text-decoration-none">
                <i class="bi bi-plus-circle"></i> Tambah KRS
            </a>

            <a href="app/tampil_krs.php" class="d-block p-3 text-decoration-none">
                <i class="bi bi-folder2"></i> Lihat KRS
            </a>

            <a href="app/tambah_jadwal.php" class="d-block p-3 text-decoration-none">
                <i class="bi bi-calendar-plus"></i> Tambah Jadwal

            <a href="auth/logout.php" class="d-block p-3 text-decoration-none">
                <i class="bi bi-journal-text"></i> Logout
            </a>
        </div>
    </div>

    <!-- ===================== SIDEBAR ===================== -->
    <div class="sidebar d-none d-lg-block">
        <h4 class="text-center mb-4">
            <i class="bi bi-grid-fill"></i> Dashboard
        </h4>
        <a href="#"><i class="bi bi-house"></i> Home</a>
        <a href="app-to-do-list/index.php"><i class="bi bi-list-check"></i> Tugas</a>
        <a href="app-notes-sederhana/index.php"><i class="bi bi-journal-text"></i> Catatan</a>
        <a href="app/krs.php"><i class="bi bi-plus-circle"></i> Tambah KRS</a>
        <a href="app/tampil_krs.php"><i class="bi bi-folder2"></i> Lihat KRS</a>
        <a href="app/tambah_jadwal.php"><i class="bi bi-calendar-plus"></i> Tambah Jadwal</a>
        <a href="auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

    </div>

    <!-- ===================== CONTENT ===================== -->
    <div class="content">

    <!-- TOPBAR -->
    <div class="topbar mb-4">
    <div class="d-flex align-items-center gap-2">
        <!-- TOMBOL SIDEBAR MOBILE -->
        <button class="btn btn-primary d-lg-none"
        data-bs-toggle="offcanvas"
        data-bs-target="#sidebarMobile">
        <i class="bi bi-list"></i>
        </button>

        <h5 id="greeting" class="mb-0"></h5>
    </div>

    <div>
        <span id="date"></span> | <span id="time"></span>
    </div>
    </div>


    <!-- STATISTIK -->
    <div class="row mb-4">
        <div class="col-md-4 col-12 mb-2">
            <div class="card card-stat bg-primary">
                <h6>Total Tugas</h6>
                <h3><?= $totalTugas ?></h3>
            </div>
        </div>

        <div class="col-md-4 col-6 mb-2">
            <div class="card card-stat bg-success">
                <h6>Selesai</h6>
                <h3><?= $selesai ?></h3>
            </div>
        </div>

        <div class="col-md-4 col-6 mb-2">
            <div class="card card-stat bg-danger">
                <h6>Belum</h6>
                <h3><?= $belum ?></h3>
            </div>
        </div>
    </div>

    <!-- TABS -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tugas">Tugas</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#catatan">Catatan</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#jadwal">Jadwal</button>
        </li>
    </ul>

    <div class="tab-content">

    <!-- ===================== TUGAS ===================== -->
    <div class="tab-pane fade show active" id="tugas">
        <div class="row g-3">

    <?php
    mysqli_data_seek($qTugas, 0);
    while ($t = mysqli_fetch_array($qTugas)) :

        $today   = new DateTime();
        $dead    = new DateTime($t['deadline']);
        $selisih = (int) $today->diff($dead)->format("%r%a");

        if ($t['status'] == 1) {
            $border = "success";
            $label  = "Selesai";
        } elseif ($selisih < 0) {
            $border = "danger";
            $label  = "Terlambat";
        } elseif ($selisih <= 3) {
            $border = "warning";
            $label  = "Deadline Dekat";
        } else {
            $border = "primary";
            $label  = "Aman";
        }
    ?>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="card card-task h-100 border-<?= $border ?>">
                    <div class="card-body">
                        <h6 class="fw-bold"><?= htmlspecialchars($t['nama_matkul']) ?></h6>
                        <small class="text-muted">
                            <i class="bi bi-calendar"></i>
                            <?= date("d M Y", strtotime($t['deadline'])) ?>
                        </small>

                        <p class="mt-2 text-muted">
                            <?= strlen($t['deskripsi']) > 90 ? substr($t['deskripsi'], 0, 90) . "..." : $t['deskripsi'] ?>
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-<?= $t['status'] ? "success" : "danger" ?>">
                                <?= $t['status'] ? "Selesai" : "Belum" ?>
                            </span>
                            <span class="badge bg-<?= $border ?>"><?= $label ?></span>
                        </div>
                    </div>
                </div>
            </div>

    <?php endwhile; ?>
        </div>
    </div>

    <!-- Catatan -->
    <div class="tab-pane fade" id="catatan">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
        <h5 class="mb-0">
            <i class="bi bi-journal-text"></i> Catatan
        </h5>
        </div>

        <div class="card-body">
        <?php while($note = mysqli_fetch_array($qNotes)):

            $tanggal_catatan = date("Y-m-d", strtotime($note['created_at']));
            $is_today = ($tanggal_catatan == date("Y-m-d"));

            $isi = $note['isi'];
            $ringkas = (strlen($isi) > 120)
            ? substr($isi, 0, 120) . "..."
            : $isi;
        ?>

        <div class="card mb-2 border-0 shadow-sm">
            <div class="card-body">

            <h6 class="fw-bold mb-1">
                <?= htmlspecialchars($note['judul']) ?>
                <?php if($is_today): ?>
                <span class="badge bg-primary ms-1">Hari ini</span>
                <?php endif; ?>
            </h6>

            <p class="text-muted mb-2">
                <?= htmlspecialchars($ringkas) ?>
            </p>

            <div class="d-flex justify-content-between align-items-center">
                <small class="text-secondary">
                <?= date("d M Y H:i", strtotime($note['created_at'])) ?>
                </small>

                <?php if(strlen($isi) > 120): ?>
                <button
                    type="button"
                    class="btn btn-sm btn-outline-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#noteModal<?= $note['id'] ?>">
                    Baca
                </button>
                <?php endif; ?>
            </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="noteModal<?= $note['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title">
                    <?= htmlspecialchars($note['judul']) ?>
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                <?= nl2br(htmlspecialchars($isi)) ?>
                </div>

                <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    Tutup
                </button>
                </div>
            </div>
            </div>
        </div>

        <?php endwhile; ?>
        </div>
    </div>
    </div>



    <!-- ===================== JADWAL ===================== -->
    <div class="tab-pane fade" id="jadwal">
    <div class="table-responsive">
    <table class="table table-hover">
    <thead class="table-light">
    <tr>
        <th>No</th>
        <th>Hari</th>
        <th>Jam</th>
        <th>Mata Kuliah</th>
        <th>Dosen</th>
        <th>Ruangan</th>
        <th class="text-center">Aksi</th>
    </tr>
    </thead>
    <tbody>
<?php
$no = 1;
while ($j = mysqli_fetch_array($qJadwal)) :
$row = ($j['hari'] == $hariSekarang) ? "table-primary" : "";
?>
<tr class="<?= $row ?>">
    <td><?= $no++ ?></td>
    <td><?= $j['hari'] ?></td>
    <td><?= $j['jam'] ?></td>
    <td><?= $j['mata_kuliah'] ?></td>
    <td><?= $j['dosen'] ?></td>
    <td><?= $j['ruangan'] ?></td>

    <td class="text-center">
        <button 
  class="btn btn-sm btn-warning"
  data-bs-toggle="modal"
  data-bs-target="#editJadwalModal"
  data-id="<?= $j['id'] ?>"
  data-hari="<?= $j['hari'] ?>"
  data-jam_mulai="<?= substr($j['jam'],0,5) ?>"
  data-jam_selesai="<?= substr($j['jam'],8,5) ?>"
  data-dosen="<?= $j['dosen'] ?>"
  data-ruangan="<?= $j['ruangan'] ?>"
>
  <i class="bi bi-pencil-square"></i>
</button>


        <a href="app/hapus_jadwal.php?id=<?= $j['id'] ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Yakin hapus jadwal ini?')">
           <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>

    </table>
    <div class="modal fade" id="editJadwalModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="app/update_jadwal.php" method="POST" class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <input type="hidden" name="id" id="edit_id">

        <div class="mb-2">
          <label>Hari</label>
          <select name="hari" id="edit_hari" class="form-select" required>
            <option>Senin</option>
            <option>Selasa</option>
            <option>Rabu</option>
            <option>Kamis</option>
            <option>Jumat</option>
            <option>Sabtu</option>
          </select>
        </div>

        <div class="row">
          <div class="col">
            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" id="edit_jam_mulai" class="form-control" required>
          </div>
          <div class="col">
            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" id="edit_jam_selesai" class="form-control" required>
          </div>
        </div>

        <div class="mt-2">
          <label>Dosen</label>
          <input type="text" name="dosen" id="edit_dosen" class="form-control" required>
        </div>

        <div class="mt-2">
          <label>Ruangan</label>
          <input type="text" name="ruangan" id="edit_ruangan" class="form-control" required>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary">Simpan Perubahan</button>
      </div>

    </form>
  </div>
</div>

    </div>
    </div>

    </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
    const time = document.getElementById("time");
    const date = document.getElementById("date");
    const greeting = document.getElementById("greeting");

    // Update jam & tanggal
    function updateTime() {
        const now = new Date();

        time.textContent = now.toLocaleTimeString("id-ID");
        date.textContent = now.toLocaleDateString("id-ID", {
            weekday: "long",
            day: "numeric",
            month: "long",
            year: "numeric"
        });
    }

    setInterval(updateTime, 1000);
    updateTime();

    // Greeting berdasarkan waktu
    const hour = new Date().getHours();
    let salam = "";

    if (hour < 11) {
        salam = "Selamat Pagi";
    } else if (hour < 15) {
        salam = "Selamat Siang";
    } else if (hour < 18) {
        salam = "Selamat Sore";
    } else {
        salam = "Selamat Malam";
    }

    // Nama user dari PHP session
    greeting.textContent = salam + ", <?= $_SESSION['username']; ?> ";
    </script>
    <script>
const editModal = document.getElementById('editJadwalModal')

editModal.addEventListener('show.bs.modal', function (event) {
  const btn = event.relatedTarget

  document.getElementById('edit_id').value = btn.getAttribute('data-id')
  document.getElementById('edit_hari').value = btn.getAttribute('data-hari')
  document.getElementById('edit_jam_mulai').value = btn.getAttribute('data-jam_mulai')
  document.getElementById('edit_jam_selesai').value = btn.getAttribute('data-jam_selesai')
  document.getElementById('edit_dosen').value = btn.getAttribute('data-dosen')
  document.getElementById('edit_ruangan').value = btn.getAttribute('data-ruangan')
})
</script>
    



    </body>
    </html>
