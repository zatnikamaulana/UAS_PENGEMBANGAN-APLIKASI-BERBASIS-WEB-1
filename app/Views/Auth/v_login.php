<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="<?= base_url('backend/css/bootstrap.min.css') ?>">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            position: relative;
        }

        /* Background Image */
        .bg-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('<?= base_url('back-end/img/bg-login.jpeg') ?>');
            background-size: cover;
            background-position: center;
            z-index: 0;
        }

        .bg-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .login-container {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .login-header {
            background: #0a4e92;
            color: #ffffff;
            padding: 30px 25px;
            text-align: center;
        }

        .login-header h4 {
            margin: 0 0 5px 0;
            font-size: 22px;
            font-weight: 600;
        }

        .login-header p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .login-body {
            padding: 30px 25px;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 500;
            color: #333;
        }

        .form-control {
            width: 100%;
            height: 45px;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: #2c3e50;
        }

        .btn-login {
            width: 100%;
            padding: 10px;
            background: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .btn-logout {
            display: block;
            width: 100%;
            padding: 10px;
            text-align: center;
            background: #dc3545;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: #bb2d3b;
            color: #fff;
        }

        .login-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 13px;
            color: #666;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .login-box {
                max-width: 100%;
            }

            .login-header {
                padding: 25px 20px;
            }

            .login-header h4 {
                font-size: 20px;
            }

            .login-body {
                padding: 25px 20px;
            }

            .form-control,
            .btn-login {
                height: 44px;
            }
        }
    </style>
</head>

<body>

    <!-- Background Image -->
    <div class="bg-image"></div>
    <div class="bg-overlay"></div>

    <!-- Login Container -->
    <div class="login-container">
        <div class="login-box">

            <div class="login-card">

                <div class="login-header">
                    <h4>Login Admin</h4>
                    <p>Gheza Auto Garage</p>
                </div>

                <div class="login-body">

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif ?>

                    <form method="post" action="<?= base_url('login') ?>">

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan username"
                                required
                                autocomplete="username">
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password">
                        </div>

                        <button type="submit" class="btn-login">
                            Masuk
                        </button>
                        <a href="<?= base_url('/') ?>"
                            class="btn-logout"
                            onclick="return confirm('Yakin ingin keluar?')">
                            Keluar
                        </a>

                    </form>

                    <div class="login-footer">
                        &copy; <?= date('Y') ?> Gheza Auto Garage. All rights reserved.
                    </div>

                </div>

            </div>

        </div>
    </div>

</body>

</html>