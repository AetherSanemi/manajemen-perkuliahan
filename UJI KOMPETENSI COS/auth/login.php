<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">

    <style>
        body {
            background: #f5f7fa;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .login-content {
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
<div class="login-wrapper">

    <!-- LOGIN CARD -->
    <div class="login-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4 col-sm-10">
                    <div class="card shadow">
                        <div class="card-body p-4">
                            <h4 class="text-center mb-4 mt-2">
                                Login Manajemen Perkuliahan
                            </h4>

                            <form method="post" action="proses_login.php">
                                <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
                                <input class="form-control mb-4" type="password" name="password" placeholder="Password" required>
                                <button class="btn btn-primary w-100">
                                    Login
                                </button>
                            </form>

                            <p class="text-center mt-3 mb-0">
                                Belum punya akun?
                                <a href="register.php">Register</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="text-center">
        <h6 class="mt-5">
            Open Mamba | Angkatan XIV | Uji Kompetensi COS | Aplikasi Manajemen Perkuliahan UNITAMA
        </h6>
    </footer>

</div>
</body>
</html>
