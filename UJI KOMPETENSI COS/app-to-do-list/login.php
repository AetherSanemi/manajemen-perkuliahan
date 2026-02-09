<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>

  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Oswald:wght@200..700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="login.css">
</head>

<body>
    <form action="proses_login.php" method="POST">
  <div class="login-box">
    <div class="login-header">
      <header>Login App To-Do-List</header>
    </div>

    <div class="input-box">
      <input type="email" class="input-field" placeholder="Email" autocomplete="off" name="email" required>
      <input type="password" class="input-field" placeholder="Password" autocomplete="off" name="password" required>
    </div>

    <div class="forgot">
      <section>
        <a href="#">Forgot Password</a>
      </section>
    </div>

    <div class="input-submit">
      <button class="submit-btn" id="submit"></button>
      <label for="submit">Sign-In</label>
    </div>

    <div class="sign-up-link">
      <p>Belum Punya Akun? <a href="register.php">Register</a></p>
    </div>

  </div>


  </form>



</body>
</html>
