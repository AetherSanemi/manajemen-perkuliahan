<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="register.css">
</head>
<body>
  <div class="register-box">
    <div class="register-header">
      <header>Register</header>
    </div>

    <form action="proses_register.php" method="POST">
      <div class="input-box">

        <input type="text" class="input-field" name="username" placeholder="Username" required>
        <input type="password" class="input-field" name="password" placeholder="Password" required>
        <input type="email" class="input-field" name="email" placeholder="E-Mail" required>
        <input type="text" class="input-field" name="namalengkap" placeholder="Nama Lengkap" required>
      </div>

      <div class="input-submit">
        <button class="submit-btn" type="submit" id="submit" name="register"></button>
        <label for="submit">Sign-Up</label>
      </div>
    </form>
    <div class="login-link">
      <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
  </div>

  <!-- FOOTER -->
    <footer class="text-center">
        <h6 class="mt-5 mb-3 text-muted">
            Open Mamba | Angkatan XIV | Uji Kompetensi COS | Aplikasi Manajemen Perkuliahan Mahasiswa
        </h6>
    </footer>
</body>
</html>
