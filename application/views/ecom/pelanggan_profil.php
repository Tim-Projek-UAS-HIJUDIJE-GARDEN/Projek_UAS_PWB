
<style>
    .profile-page {
        background: #F3F7F1;
        min-height: 85vh;
        padding: 35px 15px 55px;
    }

    .profile-banner {
        background: linear-gradient(120deg, #1E401B, #2D5A27, #477A3D);
        padding: 38px 25px;
        border-radius: 16px;
        color: white;
        margin-bottom: 35px;
        box-shadow: 0 8px 22px rgba(45, 90, 39, .15);
    }

    .profile-banner h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .profile-banner p {
        color: #E4EEDF;
        margin-bottom: 0;
    }

    .profile-card {
        max-width: 800px;
        margin: auto;
        background: white;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #E6ECE3;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .06);
    }

    .profile-card-header {
        background: #2D5A27;
        color: white;
        padding: 19px 25px;
    }

    .profile-card-header h5 {
        margin: 0;
        font-weight: 600;
    }

    .profile-card-body {
        padding: 25px;
    }

    .profile-avatar {
        width: 75px;
        height: 75px;
        background: #EAF1E8;
        color: #2D5A27;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin: 0 auto 12px;
    }

    .profile-name {
        color: #2D5A27;
        font-weight: 700;
        text-align: center;
        margin-bottom: 5px;
    }

    .profile-email {
        color: #879187;
        text-align: center;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .profile-item {
        display: flex;
        align-items: center;
        padding: 17px 15px;
        border-bottom: 1px solid #EAEFE8;
        gap: 15px;
        transition: .2s;
    }

    .profile-item:hover {
        background: #F5F9F3;
    }

    .profile-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 10px;
        background: #EAF1E8;
        color: #2D5A27;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .profile-label {
        color: #849080;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .profile-value {
        color: #303A30;
        font-weight: 600;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .btn-profile-edit {
        background: #2D5A27;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 25px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-profile-edit:hover {
        background: #1E401B;
        color: white;
        transform: translateY(-2px);
    }

    @media (max-width: 576px) {
        .profile-page {
            padding: 20px 12px 35px;
        }

        .profile-banner {
            padding: 27px 18px;
        }

        .profile-card-body {
            padding: 18px;
        }

        .profile-item {
            padding: 14px 5px;
        }
    }
</style>

<?php
$nama = isset($pelanggan['nama_pelanggan'])
    ? $pelanggan['nama_pelanggan'] : '-';

$email = isset($pelanggan['email'])
    ? $pelanggan['email'] : '-';

$telepon = isset($pelanggan['telp_pelanggan'])
    ? $pelanggan['telp_pelanggan'] : '-';

$alamat = isset($pelanggan['alamat'])
    ? $pelanggan['alamat'] : '-';
?>

<div class="profile-page">

    <div class="container">

        <!-- HEADER PROFIL -->
        <div class="profile-banner text-center">

            <h3>
                <i class="fas fa-leaf me-2"></i>
                HIJUDIJE GARDEN
            </h3>

            <h4 class="mt-3">Profil Saya</h4>

            <p>
                Kelola informasi akun dan data diri Anda.
            </p>

        </div>

        <!-- CARD PROFIL -->
        <div class="profile-card">

            <div class="profile-card-header">
                <h5>
                    <i class="fas fa-user-circle me-2"></i>
                    Data Diri Pelanggan
                </h5>
            </div>

            <div class="profile-card-body">

                <!-- AVATAR -->
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>

                <h5 class="profile-name">
                    <?= html_escape($nama) ?>
                </h5>

                <div class="profile-email">
                    <?= html_escape($email) ?>
                </div>

                <hr>

                <!-- NAMA -->
                <div class="profile-item">
                    <div class="profile-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>
                        <div class="profile-label">
                            Nama Lengkap
                        </div>

                        <div class="profile-value">
                            <?= html_escape($nama) ?>
                        </div>
                    </div>
                </div>

                <!-- EMAIL -->
                <div class="profile-item">
                    <div class="profile-icon">
                        <i class="fas fa-envelope"></i>
                    </div>

                    <div>
                        <div class="profile-label">
                            Alamat Email
                        </div>

                        <div class="profile-value">
                            <?= html_escape($email) ?>
                        </div>
                    </div>
                </div>

                <!-- TELEPON -->
                <div class="profile-item">
                    <div class="profile-icon">
                        <i class="fas fa-phone"></i>
                    </div>

                    <div>
                        <div class="profile-label">
                            No. Telepon
                        </div>

                        <div class="profile-value">
                            <?= html_escape($telepon) ?>
                        </div>
                    </div>
                </div>

                <!-- ALAMAT -->
                <div class="profile-item">
                    <div class="profile-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>

                    <div>
                        <div class="profile-label">
                            Alamat Lengkap
                        </div>

                        <div class="profile-value">
                            <?= html_escape($alamat) ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="text-center mt-4 text-muted small">Hijudije Garden Penjualan Bibit Tanaman</div>

    </div>
</div>