
<?php
$stok = (int) $produk['stok'];
$gambar_utama = !empty($list_gambar);
?>

<style>
    :root {
        --primary: #2D5A27;
        --primary-dark: #1E401B;
        --primary-light: #EAF1E8;
    }

    .detail-page {
        background: #f8faf7;
        padding: 45px 0 65px;
        min-height: 75vh;
    }

    .detail-container {
        max-width: 1200px;
    }

    .breadcrumb-detail {
        font-size: 13px;
        margin-bottom: 25px;
        color: #777;
    }

    .breadcrumb-detail a {
        color: var(--primary);
        text-decoration: none;
    }

    .detail-card {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,.045);
        border: 1px solid #edf0eb;
    }

    /* GALERI PRODUK */
    .product-gallery {
        background: #f5f8f3;
        border-radius: 13px;
        padding: 15px;
    }

    .image-produk {
        width: 100%;
        height: 390px;
        object-fit: contain;
        background: #f5f8f3;
        border-radius: 10px;
    }

    .image-nav {
        width: 100%;
        height: 90px;
        object-fit: contain;
        padding: 5px;
        background: #fff;
        border: 1px solid #e7ece4;
        border-radius: 8px;
        cursor: pointer;
    }

    .slider-nav {
        margin-top: 15px;
    }

    .slider-nav .slick-slide {
        padding: 5px;
    }

    .slider-nav .slick-current .image-nav {
        border: 2px solid var(--primary);
    }

    .no-image {
        height: 390px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--primary);
    }

    .no-image i {
        font-size: 55px;
        margin-bottom: 15px;
    }

    /* INFORMASI PRODUK */
    .produk-detail {
        padding: 5px 15px;
    }

    .detail-label {
        display: inline-block;
        background: var(--primary-light);
        color: var(--primary);
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .produk-detail h2 {
        color: #303830;
        font-size: 29px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .detail-price {
        font-size: 27px;
        color: var(--primary);
        font-weight: 700;
        margin-bottom: 20px;
    }

    .detail-info {
        padding: 16px;
        background: #f8faf7;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .detail-info p {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 13px;
        color: #666;
    }

    .detail-info p:last-child {
        margin-bottom: 0;
    }

    .detail-info strong {
        color: #333;
    }

    .stock-available {
        color: var(--primary) !important;
        font-weight: 700;
    }

    .stock-empty {
        color: #c0392b !important;
        font-weight: 700;
    }

    /* FORM PEMBELIAN */
    .produk-order {
        margin-top: 20px;
        padding: 20px;
        border: 1px solid #e9eee6;
        border-radius: 12px;
    }

    .produk-order h6 {
        color: #333;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .produk-order input {
        max-width: 150px;
        min-height: 43px;
        border-radius: 7px;
    }

    .produk-order input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(45,90,39,.10);
    }

    .product-buttons {
        margin-top: 18px;
    }

    .btn-add-cart {
        width: 100%;
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 13px;
        font-size: 14px;
        font-weight: 600;
        transition: .3s;
    }

    .btn-add-cart:hover {
        background: var(--primary-dark);
        color: #fff;
    }

    .btn-add-cart:disabled {
        background: #999;
        cursor: not-allowed;
    }

    /* DESKRIPSI */
    .deskripsi {
        margin-top: 25px;
        padding-top: 22px;
        border-top: 1px solid #edf0eb;
    }

    .deskripsi h4 {
        color: var(--primary);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 13px;
    }

    .deskripsi p {
        color: #666;
        font-size: 14px;
        line-height: 1.8;
        white-space: pre-line;
    }

    /* NOTIFIKASI */
    .detail-alert {
        border-radius: 9px;
        border-left: 4px solid var(--primary);
        background: var(--primary-light);
        color: var(--primary-dark);
        margin-bottom: 20px;
    }

    @media (max-width: 767px) {
        .detail-page {
            padding: 25px 0 40px;
        }

        .detail-card {
            padding: 15px;
        }

        .produk-detail {
            padding: 25px 5px 5px;
        }

        .produk-detail h2 {
            font-size: 23px;
        }

        .detail-price {
            font-size: 23px;
        }

        .image-produk,
        .no-image {
            height: 280px;
        }

        .image-nav {
            height: 70px;
        }
    }
</style>

<div class="detail-page">

    <div class="container detail-container">

        <!-- BREADCRUMB -->
        <div class="breadcrumb-detail">
            <a href="<?= base_url(); ?>">Beranda</a>
            <i class="fas fa-chevron-right mx-2"></i>
            <a href="<?= base_url('produk'); ?>">Katalog Produk</a>
            <i class="fas fa-chevron-right mx-2"></i>
            <span><?= html_escape($produk['nama']); ?></span>
        </div>

        <!-- NOTIFIKASI -->
        <?php if ($this->session->flashdata('message')): ?>
            <div class="alert detail-alert alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('message'); ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="detail-card">

            <div class="row align-items-start">

                <!-- GALERI GAMBAR -->
                <div class="col-lg-5 col-md-5">

                    <div class="product-gallery">

                        <?php if ($gambar_utama): ?>

                            <div class="product-slick">

                                <?php foreach ($list_gambar as $gambar): ?>
                                    <div>
                                        <img
                                            src="<?= base_url('uploads/produk/' . rawurlencode($gambar['nama_gambar'])); ?>"
                                            alt="<?= html_escape($produk['nama']); ?>"
                                            class="image-produk">
                                    </div>
                                <?php endforeach; ?>

                            </div>

                            <?php if (count($list_gambar) > 1): ?>

                                <div class="slider-nav">

                                    <?php foreach ($list_gambar as $gambar): ?>
                                        <div>
                                            <img
                                                src="<?= base_url('uploads/produk/' . rawurlencode($gambar['nama_gambar'])); ?>"
                                                alt="<?= html_escape($produk['nama']); ?>"
                                                class="image-nav">
                                        </div>
                                    <?php endforeach; ?>

                                </div>

                            <?php endif; ?>

                        <?php else: ?>

                            <div class="no-image">
                                <i class="fas fa-seedling"></i>
                                <span>Gambar belum tersedia</span>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

                <!-- INFORMASI PRODUK -->
                <div class="col-lg-7 col-md-7">

                    <div class="produk-detail">

                        <span class="detail-label">
                            <i class="fas fa-leaf me-1"></i>
                            PRODUK HIJUDIJE GARDEN
                        </span>

                        <h2><?= html_escape($produk['nama']); ?></h2>

                        <div class="detail-price">
                            Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                        </div>

                        <!-- INFORMASI -->
                        <div class="detail-info">

                            <p>
                                <span>ID Produk</span>
                                <strong>#<?= html_escape($produk['id_produk']); ?></strong>
                            </p>

                            <p>
                                <span>Stok Produk</span>

                                <strong class="<?= $stok > 0 ? 'stock-available' : 'stock-empty'; ?>">
                                    <?= $stok > 0 ? $stok . ' tersedia' : 'Stok habis'; ?>
                                </strong>
                            </p>

                            <?php if (!empty($kategori)): ?>
                                <p>
                                    <span>Kategori</span>
                                    <strong><?= html_escape($kategori['nama']); ?></strong>
                                </p>
                            <?php endif; ?>

                        </div>

                        <!-- FORM KERANJANG -->
                        <div class="produk-order">

                            <h6>
                                <i class="fas fa-shopping-bag me-2"
                                   style="color:#2D5A27;"></i>
                                Jumlah Pembelian
                            </h6>

                            <form action="<?= base_url('keranjang/tambah'); ?>"
                                  method="post">

                                <input type="hidden"
                                       name="id_produk"
                                       value="<?= $produk['id_produk']; ?>">

                                <div class="input-group">

                                    <input
                                        class="form-control"
                                        name="jumlah"
                                        type="number"
                                        value="1"
                                        min="1"
                                        max="<?= $stok; ?>"
                                        <?= $stok <= 0 ? 'disabled' : ''; ?>
                                        required>

                                </div>

                                <div class="product-buttons">

                                    <button
                                        type="submit"
                                        class="btn btn-add-cart"
                                        <?= $stok <= 0 ? 'disabled' : ''; ?>>

                                        <i class="fas fa-shopping-cart me-2"></i>

                                        <?= $stok > 0
                                            ? 'Tambah ke Keranjang'
                                            : 'Stok Sedang Habis'; ?>

                                    </button>

                                </div>

                            </form>

                        </div>

                        <!-- DESKRIPSI -->
                        <div class="deskripsi">

                            <h4>
                                <i class="fas fa-info-circle me-2"></i>
                                Deskripsi Produk
                            </h4>

                            <p><?= html_escape($produk['deskripsi']); ?></p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- KEMBALI KE KATALOG -->
        <div class="mt-4">
            <a href="<?= base_url('produk'); ?>"
               class="text-decoration-none"
               style="color:#2D5A27;font-weight:600;font-size:13px;">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali ke Katalog Produk
            </a>
        </div>

    </div>

</div>

<script>
$(document).ready(function() {

    <?php if (count($list_gambar) > 0): ?>

        $('.product-slick').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            fade: true,
            asNavFor: <?= count($list_gambar) > 1 ? "' .slider-nav'" : 'false'; ?>,
            adaptiveHeight: true
        });

        <?php if (count($list_gambar) > 1): ?>

            $('.slider-nav').slick({
                slidesToShow: Math.min(3, <?= count($list_gambar); ?>),
                slidesToScroll: 1,
                asNavFor: '.product-slick',
                dots: false,
                centerMode: false,
                focusOnSelect: true,
                arrows: true,
                responsive: [
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 3
                        }
                    }
                ]
            });

        <?php endif; ?>

    <?php endif; ?>

});
</script>