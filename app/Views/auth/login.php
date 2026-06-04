<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | UD Jaya Lestari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #2c3e50 0%, #4e73df 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }
        .login-left {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: #fff;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-left h1 {
            font-weight: 700;
            margin-bottom: 15px;
        }
        .login-left .icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        .login-right {
            padding: 50px 40px;
        }
        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78,115,223,.15);
        }
        .btn-login {
            background: #4e73df;
            border: none;
            padding: 12px;
            border-radius: 8px;
            color: #fff;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: #224abe;
            transform: translateY(-2px);
        }
        .input-group-text {
            background: #f8f9fa;
            border-radius: 8px 0 0 8px;
        }
        @media (max-width: 768px) {
            .login-left { display: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="login-card">
                    <div class="row g-0">
                        <div class="col-md-5 login-left">
                            <div class="icon"><i class="fas fa-boxes"></i></div>
                            <h1>UD Jaya Lestari</h1>
                            <p class="lead">Sistem Informasi Inventory</p>
                            <hr style="border-color: rgba(255,255,255,0.3);">
                            <small>Versi 1.0 &copy; <?= date('Y') ?></small>
                        </div>
                        <div class="col-md-7 login-right">
                            <h3 class="mb-4"><i class="fas fa-sign-in-alt"></i> Login</h3>
                            <p class="text-muted mb-4">Silakan masuk untuk melanjutkan</p>

                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert alert-danger alert-dismiss-auto alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismiss-auto alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <?php if (session()->getFlashdata('errors')): ?>
                                <div class="alert alert-danger alert-dismiss-auto">
                                    <ul class="mb-0">
                                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                            <li><?= $error ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form action="<?= base_url('login') ?>" method="post">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus value="<?= old('username') ?>">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                                            <i class="fas fa-eye" id="eyeIcon"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-login">
                                    <i class="fas fa-sign-in-alt"></i> Masuk
                                </button>
                            </form>

                            <hr class="my-4">
                            <div class="text-muted small">
                                <strong>Akun Default:</strong><br>
                                Admin: <code>admin</code> / <code>admin123</code><br>
                                Admin Gudang: <code>gudang</code> / <code>gudang123</code>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pass = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (pass.type === 'password') {
                pass.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                pass.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
