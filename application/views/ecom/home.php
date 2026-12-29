
<style>
    :root {
        --garden-primary: #2D5A27;
        --garden-dark: #1E401B;
        --garden-light: #EAF1E8;
    }

    /* BAGIAN PRODUK */
    .garden-products {
        margin-top: 35px;
        margin-bottom: 30px;
    }

    .garden-section-title {
        margin-bottom: 25px;
    }

    .garden-section-title h3 {
        color: var(--garden-primary);
        font-weight: 700;
        font-size: 26px;
        margin-bottom: 8px;
    }

    .garden-section-title p {
        color: #777;
        font-size: 14px;
    }

    .garden-title-line {
        width: 65px;
        height: 4px;
        background: var(--garden-primary);
        border-radius: 10px;
        margin: 12px auto 0;
    }

    /* CARD PRODUK */
    .garden-product-card {
        border: 1px solid #eeeeee;
        border-radius: 12px;
        overflow: hidden;
        height: 100%;
        background: #ffffff;
        transition: all .3s ease;
        position: relative;
    }

    .garden-product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(45, 90, 39, .15);
        border-color: #c9dbc5;
    }

    /* GAMBAR PRODUK */
    .garden-product-image {
        height: 220px;
        overflow: hidden;
        background: var(--garden-light);
    }

    .garden-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .garden-product-card:hover .garden-product-image img {
        transform: scale(1.06);
    }

    .garden-no-image {
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        background: var(--garden-light);
        color: var(--garden-primary);
        font-size: 14px;
    }

    /* INFORMASI PRODUK */
    .garden-product-body {
        padding: 16px;
    }

    .garden-product-name {
        color: #303030;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 12px;
        min-height: 40px;
    }

    .garden-product-name:hover {
        color: var(--garden-primary);
    }

    /* HARGA */
    .garden-price {
        color: var(--garden-primary);
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .garden-price small {
        font-size: 12px;
        font-weight: 500;
    }

    /* STOK */
    .garden-stock {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: var(--garden-light);
        color: var(--garden-primary);
        font-size: 11px;
        font-weight: 600;
    }

    .garden-stock-empty {
        background: #fce8e8;
        color: #c0392b;
    }

    /* TOMBOL */
    .garden-detail-btn {
        display: block;
        text-align: center;
        padding: 9px;
        margin-top: 12px;
        border: 1px solid var(--garden-primary);
        border-radius: 7px;
        color: var(--garden-primary);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .3s;
    }

    .garden-detail-btn:hover {
        background: var(--garden-primary);
        color: white;
    }

    /* TOMBOL SEMUA PRODUK */
    .garden-all-product-btn {
        display: inline-block;
        background: var(--garden-primary);
        color: #ffffff;
        padding: 12px 28px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
        transition: .3s;
    }

    .garden-all-product-btn:hover {
        background: var(--garden-dark);
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* RESPONSIVE */
    @media (max-width: 576px) {
        .garden-product-image {
            height: 170px;
        }

        .garden-product-name {
            font-size: 14px;
        }

        .garden-product-body {
            padding: 12px;
        }

        .garden-price {
            font-size: 16px;
        }

        .garden-section-title h3 {
            font-size: 22px;
        }
    }
</style>


<!-- DAFTAR PRODUK HIJUDIJE GARDEN -->
<div class="container garden-products" id="daftar-produk">

    <!-- JUDUL -->
    <div class="garden-section-title text-center">

        <h3>Pilihan Bibit Tanaman</h3>

        <p>
            Temukan berbagai pilihan bibit tanaman
            berkualitas untuk kebutuhan Anda.
        </p>

        <div class="garden-title-line"></div>

    </div>


    <!-- GRID PRODUK -->
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">

        <?php if (!empty($list_produk)) : ?>

            <?php foreach ($list_produk as $key => $value) : ?>

                <?php
                    $gambar = $gambar_model->get_by_produk_id(
                        $value['id_produk']
                    );

                    $stok = (int) $value['stok'];
                ?>

                <div class="col">

                    <div class="garden-product-card">

                        <!-- FOTO PRODUK -->
                        <a href="<?= base_url('produk/') . $value['id_produk'] ?>"
                           class="text-decoration-none">

                            <div class="garden-product-image">

                                <?php if (!empty($gambar) && !empty($gambar[0]['nama_gambar'])) : ?>

                                    <img
                                        src="<?= base_url('uploads/produk/') . rawurlencode($gambar[0]['nama_gambar']) ?>"
                                        alt="<?= html_escape($value['pd_nama']) ?>"
                                        loading="lazy"
                                    >

                                <?php else : ?>

                                    <div class="garden-no-image">
                                        <span>Gambar belum tersedia</span>
                                    </div>

                                <?php endif; ?>

                            </div>

                        </a>


                        <!-- INFORMASI PRODUK -->
                        <div class="garden-product-body">

                            <a href="<?= base_url('produk/') . $value['id_produk'] ?>"
                               class="text-decoration-none">

                                <h5 class="garden-product-name">
                                    <?= html_escape($value['pd_nama']) ?>
                                </h5>

                            </a>


                            <!-- HARGA -->
                            <div class="garden-price">

                                <small>Rp</small>

                                <?= number_format(
                                    (float) $value['harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>

                            </div>


                            <!-- STOK -->
                            <div class="mb-2">

                                <?php if ($stok > 0) : ?>

                                    <span class="garden-stock">
                                        <?= $stok ?> tersedia
                                    </span>

                                <?php else : ?>

                                    <span class="garden-stock garden-stock-empty">
                                        Stok habis
                                    </span>

                                <?php endif; ?>

                            </div>


                            <!-- DETAIL PRODUK -->
                            <a href="<?= base_url('produk/') . $value['id_produk'] ?>"
                               class="garden-detail-btn">

                                Lihat Detail

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else : ?>

            <div class="col-12">

                <div class="alert alert-light text-center p-4">

                    <h5>Belum Ada Produk</h5>

                    <p class="mb-0">
                        Saat ini belum ada produk yang tersedia.
                        Silakan kunjungi kembali nanti.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>


    <!-- TOMBOL LIHAT SEMUA -->
    <div class="text-center mt-5">

        <a href="#daftar-produk"
           class="garden-all-product-btn">

            Lihat Semua Produk

        </a>

    </div>

</div>