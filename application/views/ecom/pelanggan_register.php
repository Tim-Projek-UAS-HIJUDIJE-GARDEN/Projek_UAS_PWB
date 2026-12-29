<style>
    :root {
    --garden-primary: #2D5A27;
    --garden-dark: #1E401B;
    --garden-light: #EAF1E8;
    }

    .register-page {
        background: #F3F8F2;
        min-height: 100vh;
        padding: 45px 15px;
    }

    .register-banner {
        background: linear-gradient(120deg, #176B24, #228B22, #43A047);
        border-radius: 18px;
        padding: 35px 25px;
        color: white;
        margin-bottom: 30px;
        box-shadow: 0 8px 22px rgba(34, 139, 34, .16);
    }

    .register-banner h3 {
        font-weight: 700;
        letter-spacing: .5px;
    }

    .register-banner p {
        color: #E8F5E9;
        margin-bottom: 0;
    }

    .register-card {
        max-width: 650px;
        margin: auto;
        background: white;
        border-radius: 18px;
        padding: 35px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, .07);
        border-top: 5px solid #228B22;
    }

    .register-title {
        color: #176B24;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .register-description {
        color: #7A887A;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .register-page .form-control {
        border: 1px solid #DCE8DC;
        border-radius: 9px;
        padding: 12px 14px;
        transition: .25s;
    }

    .register-page .form-control:focus {
        border-color: #228B22;
        box-shadow: 0 0 0 3px rgba(34, 139, 34, .12);
    }

    .register-page .form-floating label {
        color: #748274;
    }

    .register-page .form-floating .form-control:focus ~ label,
    .register-page .form-floating .form-control:not(:placeholder-shown) ~ label {
        color: #228B22;
    }

    .btn-register {
        background: #228B22;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 13px;
        font-weight: 600;
        transition: .25s;
    }

    .btn-register:hover {
        background: #176B24;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(34, 139, 34, .2);
    }

    .btn-login {
        border: 1px solid #228B22;
        color: #228B22;
        border-radius: 9px;
        padding: 12px;
        font-weight: 600;
        transition: .25s;
    }

    .btn-login:hover {
        background: #EAF5EA;
        color: #176B24;
    }

    .register-footer {
        text-align: center;
        color: #879487;
        font-size: 12px;
        margin-top: 25px;
    }

    @media (max-width: 576px) {
        .register-page {
            padding: 25px 12px;
        }

        .register-card {
            padding: 23px 18px;
        }

        .register-banner {
            padding: 27px 20px;
        }
    }
</style>

<div class="register-page">

    <div class="container">

        <!-- HEADER REGISTER -->
        <div class="register-banner text-center">
            <h3>
                <i class="fas fa-leaf me-2"></i>
                HIJUDIJE GARDEN
            </h3>

            <p class="mt-2">
                Selamat Datang di Toko Bibit Tanaman Kami
            </p>
        </div>

        <!-- CARD REGISTER -->
        <div class="register-card">

            <div class="text-center">
                <h4 class="register-title">
                    Buat Akun Pelanggan
                </h4>

                <p class="register-description">
                    Lengkapi informasi berikut untuk membuat akun baru.
                </p>
            </div>

            <!-- NOTIFIKASI -->
            <?php if ($this->session->flashdata('message')) : ?>
                <?= $this->session->flashdata('message') ?>
            <?php endif; ?>

            <!-- VALIDASI -->
            <?php if (validation_errors()) : ?>
                <div class="alert alert-danger">
                    <?= validation_errors() ?>
                </div>
            <?php endif; ?>

            <!-- FORM -->
            <form action="<?= base_url('register') ?>"
                  method="POST"
                  id="formReg">

                <!-- NAMA -->
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        name="nama_pelanggan"
                        class="form-control"
                        id="nama_pelanggan"
                        placeholder="Nama Lengkap"
                        value="<?= set_value('nama_pelanggan') ?>"
                        maxlength="100"
                        required>

                    <label for="nama_pelanggan">
                        <i class="fas fa-user me-2"></i>
                        Nama Lengkap
                    </label>
                </div>

                <!-- TELEPON -->
                <div class="form-floating mb-3">
                    <input
                        type="tel"
                        name="telp_pelanggan"
                        class="form-control"
                        id="telp_pelanggan"
                        placeholder="Nomor Telepon"
                        value="<?= set_value('telp_pelanggan') ?>"
                        maxlength="100"
                        required>

                    <label for="telp_pelanggan">
                        <i class="fas fa-phone me-2"></i>
                        Nomor Telepon
                    </label>
                </div>

                <!-- ALAMAT -->
                <div class="form-floating mb-3">
                    <textarea
                        name="alamat"
                        class="form-control"
                        id="alamat"
                        placeholder="Alamat Lengkap"
                        maxlength="100"
                        style="height: 110px"
                        required><?= set_value('alamat') ?></textarea>

                    <label for="alamat">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Alamat Lengkap
                    </label>
                </div>

                <!-- EMAIL -->
                <div class="form-floating mb-3">
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        id="email"
                        placeholder="Email"
                        value="<?= set_value('email') ?>"
                        maxlength="50"
                        required>

                    <label for="email">
                        <i class="fas fa-envelope me-2"></i>
                        Alamat Email
                    </label>
                </div>

                <!-- PASSWORD -->
                <div class="form-floating mb-4">
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        id="password"
                        placeholder="Password"
                        minlength="6"
                        required>

                    <label for="password">
                        <i class="fas fa-lock me-2"></i>
                        Password (Minimal 6 Karakter)
                    </label>
                </div>

                <!-- BUTTON REGISTER -->
                <button
                    type="submit"
                    class="btn btn-register w-100">

                    <i class="fas fa-user-plus me-2"></i>
                    Daftar Sekarang

                </button>

            </form>

            <div class="text-center my-3">
                <small class="text-muted">Sudah memiliki akun?</small>
            </div>

            <!-- BUTTON LOGIN -->
            <a href="<?= base_url('login') ?>"
               class="btn btn-login w-100">

                <i class="fas fa-sign-in-alt me-2"></i>
                Login

            </a>

        </div>

        <div class="register-footer">Hijudije Garden Penjualan Bibit Tanaman</div>

    </div>
</div>