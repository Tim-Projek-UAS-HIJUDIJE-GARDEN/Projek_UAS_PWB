<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="HiJuDiJe Garden - Toko bibit tanaman">
    <meta name="author" content="HiJuDiJe Garden">

    <title>HiJuDiJe Garden</title>

    <!-- CSS Utama -->
    <link href="<?= base_url('assets/css/styles.css') ?>" rel="stylesheet">

    <!-- Font Awesome -->
    <script src="<?= base_url('assets/plugins/fontawesome/js/all.js') ?>"
        crossorigin="anonymous"></script>

    <!-- jQuery -->
    <script src="<?= base_url('assets/plugins/jquery/jquery-1.11.0.min.js') ?>"
        crossorigin="anonymous"></script>

    <!-- Slick CSS -->
    <link rel="stylesheet"
        href="<?= base_url('assets/plugins/slick/slick.css') ?>">

    <link rel="stylesheet"
        href="<?= base_url('assets/plugins/slick/slick-theme.css') ?>">

    <!-- CSS IDENTITAS HIJUDIJE GARDEN -->
    <style>
        :root {
            --primary: #2D5A27;
            --primary-dark: #1E401B;
            --primary-light: #EAF1E8;
            --white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #FFFFFF;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar-hijudije {
            background-color: var(--primary) !important;
            padding: 12px 0;
            border-bottom: 3px solid var(--primary-dark);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.10);
        }

        .navbar-hijudije .navbar-brand {
            color: var(--white) !important;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-right: 30px;
        }

        .navbar-hijudije .navbar-brand:hover {
            color: var(--primary-light) !important;
        }

        .navbar-hijudije .navbar-toggler {
            border: 1px solid rgba(255,255,255,0.6);
            padding: 7px 10px;
        }

        .navbar-hijudije .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(255,255,255,0.2);
        }

        /* =========================
           SEARCH
        ========================= */

        .navbar-search {
            max-width: 250px;
            width: 100%;
            margin-right: auto;
        }

        .navbar-search input {
            border: 1px solid #DDE5DA;
            border-radius: 7px;
            padding: 9px 13px;
            font-size: 14px;
        }

        .navbar-search input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(45,90,39,0.15);
        }

        /* =========================
           TOMBOL NAVBAR
        ========================= */

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-hijudije .btn-nav {
            color: var(--white);
            border: 1px solid rgba(255,255,255,0.85);
            background: transparent;
            border-radius: 6px;
            padding: 9px 15px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .navbar-hijudije .btn-nav:hover {
            background-color: var(--white);
            color: var(--primary) !important;
            border-color: var(--white);
        }

        .navbar-hijudije .btn-logout {
            background-color: var(--primary-dark);
            border: 1px solid var(--primary-dark);
            color: var(--white);
            border-radius: 6px;
            padding: 9px 15px;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .navbar-hijudije .btn-logout:hover {
            background-color: var(--white);
            color: var(--primary-dark);
        }

        .navbar-hijudije .btn-register {
            background-color: var(--white);
            border: 1px solid var(--white);
            color: var(--primary);
            border-radius: 6px;
            padding: 9px 15px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .navbar-hijudije .btn-register:hover {
            background-color: var(--primary-light);
            color: var(--primary-dark);
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 991px) {

            .navbar-hijudije .navbar-brand {
                font-size: 19px;
                margin-right: 0;
            }

            .navbar-search {
                max-width: 100%;
                margin: 15px 0;
            }

            .navbar-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                padding-bottom: 10px;
            }

            .navbar-actions .btn {
                text-align: center;
            }
        }

        @media (max-width: 576px) {

            .navbar-hijudije {
                padding: 10px 0;
            }

            .navbar-actions {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                width: 100%;
            }

            .navbar-actions a {
                text-align: center;
            }

            .navbar-hijudije .navbar-brand {
                font-size: 17px;
            }
        }
    </style>

</head>

<body>

    <!-- NAVBAR HIJUDIJE GARDEN -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-hijudije mb-2"
        aria-label="Navigasi utama">

        <div class="container">

            <!-- LOGO / NAMA WEBSITE -->
            <a class="navbar-brand" href="<?= base_url() ?>">
                HIJUDIJE GARDEN
            </a>

            <!-- TOGGLER MOBILE -->
            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarsExample07"
                aria-controls="navbarsExample07"
                aria-expanded="false"
                aria-label="Buka navigasi">

                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENU NAVBAR -->
            <div class="collapse navbar-collapse" id="navbarsExample07">

                <!-- SEARCH -->
                <form role="search"
                    action="<?= base_url('produk') ?>"
                    method="get"
                    class="navbar-search">

                    <input
                        class="form-control"
                        type="search"
                        name="cari"
                        placeholder="Cari produk..."
                        aria-label="Cari produk">
                </form>

                <!-- MENU PELANGGAN -->
                <?php if ($this->session->has_userdata('pelanggan_login')) : ?>

                    <div class="navbar-actions">

                        <a href="<?= base_url('profil') ?>"
                            class="btn-nav">
                            <i class="fas fa-user me-1"></i>
                            Profil
                        </a>

                        <a href="<?= base_url('pesanan') ?>"
                            class="btn-nav">
                            <i class="fas fa-receipt me-1"></i>
                            Pesanan
                        </a>

                        <a href="<?= base_url('keranjang') ?>"
                            class="btn-nav">
                            <i class="fas fa-shopping-cart me-1"></i>
                            Keranjang
                        </a>

                        <a href="<?= base_url('logout') ?>"
                            class="btn-logout">
                            <i class="fas fa-sign-out-alt me-1"></i>
                            Logout
                        </a>

                    </div>

                <?php else : ?>

                    <!-- MENU PENGUNJUNG -->
                    <div class="navbar-actions">

                        <a href="<?= base_url('login') ?>"
                            class="btn-nav">
                            Login
                        </a>

                        <a href="<?= base_url('register') ?>"
                            class="btn-register">
                            Register
                        </a>

                    </div>

                <?php endif; ?>

            </div>
        </div>
    </nav>
</body>
</html>