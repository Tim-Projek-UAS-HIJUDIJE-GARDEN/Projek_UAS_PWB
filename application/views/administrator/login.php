<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HiJuDiJe Garden - Login</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>dist/css/adminlte.min.css">

    <style>
        html,
        body.login-page {
            background: linear-gradient(160deg, #1f4d1c 0%, #2D5A27 55%, #3a7a33 100%) !important;
            min-height: 100vh;
        }

        .login-logo {
            margin-bottom: 22px;
        }

        .login-logo a {
            color: #ffffff !important;
            font-weight: 700;
            text-decoration: none;
            text-shadow: 0 2px 6px rgba(0, 0, 0, .35);
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .login-logo .logo-icon {
            width: 52px;
            height: 52px;
            background: #ffffff;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .25);
        }

        .login-logo .logo-icon i {
            font-size: 1.5rem;
            color: #2D5A27;
        }

        .login-logo .brand-sub {
            font-weight: 300;
            color: #cfe8cf;
        }

        .login-box .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .28);
            overflow: hidden;
            position: relative;
        }

        .login-box .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2D5A27, #4CAF50, #8BC34A);
        }

        .login-card-body {
            padding: 32px 28px !important;
        }

        .login-box-msg {
            color: #2D5A27;
            font-weight: 500;
            text-align: center;
            padding-bottom: 14px;
            margin-bottom: 22px;
            border-bottom: 1px solid #e3ede3;
        }

        .login-box-msg i {
            color: #4CAF50;
            margin-right: 6px;
        }

        .input-group .form-control {
            border: 1px solid #d7e3d7;
            border-right: none;
            border-radius: 8px 0 0 8px;
            padding: 11px 14px;
            background: #f8faf8;
        }

        .input-group .form-control:focus {
            border-color: #2D5A27;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(45, 90, 39, .12);
        }

        .input-group .input-group-text {
            background: #2D5A27 !important;
            border: 1px solid #2D5A27 !important;
            border-left: none !important;
            border-radius: 0 8px 8px 0 !important;
            color: #fff !important;
        }

        .input-group .input-group-text .fas {
            color: #fff !important;
        }

        .btn-primary {
            background: #2D5A27 !important;
            border-color: #2D5A27 !important;
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 18px;
        }

        .btn-primary:hover {
            background: #245020 !important;
            border-color: #245020 !important;
        }

        .login-footer-brand {
            text-align: center;
            margin-top: 22px;
            color: rgba(255, 255, 255, .9);
            font-size: .85rem;
            text-shadow: 0 1px 4px rgba(0, 0, 0, .4);
        }

        .login-footer-brand i {
            color: #8BC34A;
        }

        .alert {
            border-radius: 8px;
            border: none;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2D5A27;
            border-left: 4px solid #2D5A27;
        }

        .alert-danger {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }
    </style>
</head>

<body class="hold-transition login-page">

    <div class="login-box">

        <div class="login-logo">
            <a href="<?= base_url() ?>">
                <span>HiJuDiJe <span class="brand-sub">Garden</span></span>
            </a>
        </div>

        <div class="card">
            <div class="card-body login-card-body">

                <p class="login-box-msg">
                    </i> Masuk ke Sistem Administrator
                </p>

                <?php if ($this->session->flashdata('message')) { ?>
                    <?= $this->session->flashdata('message') ?>
                <?php } ?>

                <form action="<?= base_url('admin/login') ?>" method="post">

                    <div class="input-group mb-3">
                        <input class="form-control" id="inputUsername" name="inputUsername" type="text" placeholder="Masukkan Username" required autocomplete="username" />
                        <small class="text-danger"><em><?= form_error('inputUsername') ?></em></small>
                        <div class="input-group-append">
                            <div class="input-group-text"><span class="fas fa-user"></span></div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input class="form-control" id="inputPassword" name="inputPassword" type="password" placeholder="Masukkan Password" required autocomplete="current-password" />
                        <small class="text-danger"><em><?= form_error('inputPassword') ?></em></small>
                        <div class="input-group-append">
                            <div class="input-group-text"><span class="fas fa-lock"></span></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                            </button>
                        </div>
                    </div>

                </form>

            </div>
            <!-- /.login-card-body -->
        </div>

    </div>
    <!-- /.login-box -->

    <!-- Footer -->
    <div class="login-footer-brand">
        <p>&copy; 2026 HiJuDiJe Garden - Sistem Penjualan Bibit Tanaman</p>
    </div>

    <!-- jQuery -->
    <script src="<?= base_url('assets/') ?>plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url('assets/') ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url('assets/') ?>dist/js/adminlte.min.js"></script>

</body>

</html>