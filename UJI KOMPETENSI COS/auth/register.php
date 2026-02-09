<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Register</title>
<link href="../css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #f5f7fa;
    }

    .auth-wrapper {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .auth-content {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card {
        border-radius: 1rem;
    }

    footer {
        font-size: 0.8rem;
        color: #6c757d;
        padding: 12px 0;
        border-top: 1px solid #e5e7eb;
        background: #fff;
    }
</style>
</head>

<body>
<div class="auth-wrapper">

    <!-- REGISTER CARD -->
    <div class="auth-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4 col-sm-10">
                    <div class="card shadow">
                        <div class="card-body p-4">
                            <h4 class="text-center mb-4 mt-2">
                                Register Akun
                            </h4>

                            <form method="post" action="proses_register.php">
                                <input class="form-control mb-3" name="username" placeholder="Username" required>
                                <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
                                <input class="form-control mb-4" type="password" name="password" placeholder="Password" required>
                                
                                <button class="btn btn-primary w-100">
                                    Daftar
                                </button>
                            </form>

                            <p class="text-center mt-3 mb-0">
                                Sudah punya akun?
                                <a href="login.php">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="text-center">
        <h6 class="mt-2 mt-2">
          &copy; 2026 | Open Mamba | XIV | Uji Kompetensi COS | Aplikasi Manajemen Perkuliahan UNITAMA
        </h6>
    </footer>

</div>
</body>
</html>
