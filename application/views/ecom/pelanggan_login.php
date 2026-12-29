<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di HiJuDiJe Garden</title>

    <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap/css/bootstrap.min.css') ?>">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: linear-gradient(
                135deg,
                #194d24,
                #286b32,
                #194d24
            );
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        .brand-title {
            color: white;
            font-size: 27px;
            margin-bottom: 25px;
            font-weight: 300;
        }

        .brand-title strong {
            font-weight: bold;
        }

        .login-card {
            background: #fff;
            border-radius: 13px;
            padding: 30px 25px;
            border-top: 5px solid #8bc34a;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: left;
        }

        .login-heading {
            text-align: center;
            color: #45613f;
            font-size: 14px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .form-control {
            height: 45px;
            border-radius: 7px;
            background: #edf2fc;
            border: 1px solid #d6dce7;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: #36783b;
            box-shadow: 0 0 0 0.15rem rgba(54,120,59,.15);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .btn-login {
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 7px;
            background: #285b2c;
            color: white;
            font-weight: bold;
            transition: .2s;
        }

        .btn-login:hover {
            background: #194522;
            color: white;
        }

        .register-link {
            display: block;
            text-align: center;
            color: #285b2c;
            margin-top: 18px;
            text-decoration: none;
            font-size: 13px;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        .login-footer {
            color: white;
            font-size: 11px;
            margin-top: 30px;
        }

        .alert {
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="brand-title">
        <strong>HiJuDiJe</strong> Garden
    </div>

    <div class="login-card">

        <div class="login-heading">Silahkan Login...</div>

        <?php if ($this->session->flashdata('message')) : ?>
            <?= $this->session->flashdata('message') ?>
        <?php endif; ?>

        <?php if (validation_errors()) : ?>
            <div class="alert alert-danger">
                <?= validation_errors() ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="POST">

            <div class="form-group">
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Alamat Email"
                    value="<?= set_value('email') ?>"
                    required>
            </div>

            <div class="form-group">
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Password"
                    required>
            </div>

            <button type="submit" class="btn btn-login">
                &#10148; Masuk
            </button>

        </form>

        <a href="<?= base_url('register') ?>" class="register-link">
            Belum mempunyai akun? <strong>Daftar sekarang</strong>
        </a>

    </div>

    <div class="login-footer">HiJuDiJe Garden - Penjualan Bibit Tanaman</div>

</div>

</body>
</html>