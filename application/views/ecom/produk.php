
<div class="catalog-page">
    <div class="container-fluid catalog-container">

        <!-- HEADER KATALOG -->
        <div class="catalog-heading text-center">
            <span class="catalog-subtitle">HIJUDIJE GARDEN</span>
            <h2>Katalog Produk</h2>
            <p>Temukan berbagai pilihan bibit tanaman berkualitas untuk kebun Anda.</p>
        </div>

        <!-- PENCARIAN DAN FILTER -->
        <form action="<?= base_url('produk'); ?>" method="get"
              class="filter-card">

            <div class="row g-3 align-items-end">

                <div class="col-lg-5 col-md-5">
                    <label class="form-label">Cari Produk</label>
                    <input type="text"
                           name="cari"
                           class="form-control"
                           placeholder="Cari nama bibit tanaman..."
                           value="<?= html_escape($keyword); ?>">
                </div>

                <div class="col-lg-3 col-md-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>

                        <?php foreach ($list_kategori as $kat): ?>
                            <option value="<?= $kat['id_kategori']; ?>"
                                <?= ((string)$kategori_aktif === (string)$kat['id_kategori']) ? 'selected' : ''; ?>>
                                <?= html_escape($kat['nama']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-lg-2 col-md-2">
                    <label class="form-label">Urutkan</label>
                    <select name="sort" class="form-select">
                        <option value="terbaru" <?= $sort == 'terbaru' ? 'selected' : ''; ?>>Terbaru</option>
                        <option value="termurah" <?= $sort == 'termurah' ? 'selected' : ''; ?>>Harga Termurah</option>
                        <option value="termahal" <?= $sort == 'termahal' ? 'selected' : ''; ?>>Harga Termahal</option>
                        <option value="nama" <?= $sort == 'nama' ? 'selected' : ''; ?>>Nama A-Z</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-2">
                    <button type="submit" class="btn btn-search w-100">
                        <i class="fas fa-search"></i> Cari Produk
                    </button>
                </div>

            </div>
        </form>

        <!-- INFORMASI PRODUK -->
        <div class="catalog-toolbar">
            <div>
                <h5>Semua Produk</h5>
                <p>Produk pilihan HiJuDiJe Garden</p>
            </div>

            <span class="product-count">
                <?= number_format($total_produk, 0, ',', '.'); ?> produk ditemukan
            </span>
        </div>

        <!-- DAFTAR PRODUK -->
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">

            <?php if (!empty($list_produk)): ?>

                <?php foreach ($list_produk as $produk): ?>

                    <?php
                        $gambar = isset($gambar_produk[$produk['id_produk']])
                            ? $gambar_produk[$produk['id_produk']]
                            : array();

                        $gambar_url = !empty($gambar)
                            ? base_url('uploads/produk/') . rawurlencode($gambar[0]['nama_gambar'])
                            : base_url('assets/img/no-image.png');
                    ?>

                    <div class="col">

                        <div class="card product-card h-100">

                            <!-- GAMBAR PRODUK -->
                            <div class="product-image">
                                <img src="<?= $gambar_url; ?>"
                                     alt="<?= html_escape($produk['nama']); ?>"
                                     onerror="this.onerror=null;this.src='<?= base_url('assets/img/no-image.png'); ?>';">

                                <?php if ((int)$produk['stok'] > 0): ?>
                                    <span class="stock-badge available">
                                        <i class="fas fa-check-circle"></i> Tersedia
                                    </span>
                                <?php else: ?>
                                    <span class="stock-badge empty">
                                        Stok Habis
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- INFORMASI PRODUK -->
                            <div class="card-body">

                                <div class="product-category">
                                    <?= html_escape($produk['kt_nama'] ?? 'Tanaman'); ?>
                                </div>

                                <h6 class="product-name">
                                    <?= html_escape($produk['nama']); ?>
                                </h6>

                                <div class="product-price">
                                    Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                                </div>

                                <div class="product-stock">
                                    <i class="fas fa-box"></i>
                                    Stok: <?= (int)$produk['stok']; ?>
                                </div>

                                <a href="<?= base_url('produk/' . $produk['id_produk']); ?>"
                                   class="btn btn-detail w-100">
                                    Lihat Detail
                                    <i class="fas fa-arrow-right ms-1"></i>
                                </a>

                            </div>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12">
                    <div class="empty-product">
                        <i class="fas fa-seedling"></i>
                        <h5>Produk Tidak Ditemukan</h5>
                        <p>Silakan coba kata pencarian atau kategori lainnya.</p>

                        <a href="<?= base_url('produk'); ?>" class="btn btn-search">
                            Tampilkan Semua Produk
                        </a>
                    </div>
                </div>

            <?php endif; ?>

        </div>

        <!-- PAGINATION -->
        <?php if ($total_halaman > 1): ?>

            <?php
                $query_params = array(
                    'cari' => $keyword,
                    'kategori' => $kategori_aktif,
                    'sort' => $sort
                );
            ?>

            <nav class="catalog-pagination">
                <ul class="pagination justify-content-center">

                    <?php if ($halaman > 1): ?>
                        <?php
                            $query_params['halaman'] = $halaman - 1;
                        ?>

                        <li class="page-item">
                            <a class="page-link"
                               href="<?= base_url('produk?' . http_build_query($query_params)); ?>">
                                &laquo;
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                        <?php
                            $query_params['halaman'] = $i;
                        ?>

                        <li class="page-item <?= $halaman == $i ? 'active' : ''; ?>">
                            <a class="page-link"
                               href="<?= base_url('produk?' . http_build_query($query_params)); ?>">
                                <?= $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($halaman < $total_halaman): ?>
                        <?php
                            $query_params['halaman'] = $halaman + 1;
                        ?>

                        <li class="page-item">
                            <a class="page-link"
                               href="<?= base_url('produk?' . http_build_query($query_params)); ?>">
                                &raquo;
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>
            </nav>

        <?php endif; ?>

    </div>
</div>

<style>
    /* HALAMAN KATALOG */
    .catalog-page {
        background: #f8faf7;
        min-height: 80vh;
        padding: 45px 0 60px;
    }

    .catalog-container {
        max-width: 1400px;
        margin: auto;
        padding-left: 30px;
        padding-right: 30px;
    }

    /* HEADER */
    .catalog-heading {
        margin-bottom: 35px;
    }

    .catalog-subtitle {
        display: inline-block;
        color: #72916c;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        margin-bottom: 8px;
    }

    .catalog-heading h2 {
        color: #2D5A27;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .catalog-heading p {
        color: #777;
        font-size: 14px;
    }

    /* FILTER */
    .filter-card {
        background: #fff;
        border: 1px solid #edf0eb;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 35px;
        box-shadow: 0 3px 15px rgba(0,0,0,.035);
    }

    .filter-card .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #444;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        min-height: 43px;
        border: 1px solid #ddd;
        border-radius: 7px;
        font-size: 13px;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #2D5A27;
        box-shadow: 0 0 0 3px rgba(45,90,39,.10);
    }

    .btn-search {
        background: #2D5A27;
        color: #fff;
        border: none;
        border-radius: 7px;
        min-height: 43px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-search:hover {
        background: #1E401B;
        color: #fff;
    }

    /* TOOLBAR */
    .catalog-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .catalog-toolbar h5 {
        font-size: 19px;
        color: #333;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .catalog-toolbar p {
        color: #888;
        font-size: 12px;
        margin-bottom: 0;
    }

    .product-count {
        color: #777;
        font-size: 13px;
    }

    /* PRODUCT CARD */
    .product-card {
        border: 1px solid #edf0eb;
        border-radius: 13px;
        overflow: hidden;
        background: #fff;
        transition: all .3s ease;
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,.09);
    }

    /* PRODUCT IMAGE */
    .product-image {
        height: 230px;
        position: relative;
        overflow: hidden;
        background: #edf2ea;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.06);
    }

    .stock-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 600;
    }

    .available {
        color: #2D5A27;
        background: #EAF1E8;
    }

    .empty {
        color: #842029;
        background: #f8d7da;
    }

    /* PRODUCT INFORMATION */
    .product-card .card-body {
        padding: 17px;
        display: flex;
        flex-direction: column;
    }

    .product-category {
        color: #80917b;
        font-size: 11px;
        margin-bottom: 8px;
    }

    .product-name {
        color: #333;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.5;
        min-height: 45px;
        margin-bottom: 10px;
    }

    .product-price {
        color: #2D5A27;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .product-stock {
        color: #888;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .btn-detail {
        background: #2D5A27;
        color: #fff;
        border-radius: 7px;
        padding: 10px;
        font-size: 12px;
        font-weight: 600;
        margin-top: auto;
    }

    .btn-detail:hover {
        background: #1E401B;
        color: #fff;
    }

    /* EMPTY PRODUCT */
    .empty-product {
        background: #fff;
        border-radius: 12px;
        padding: 60px 20px;
        text-align: center;
        width: 100%;
    }

    .empty-product > i {
        font-size: 45px;
        color: #2D5A27;
        margin-bottom: 18px;
    }

    .empty-product h5 {
        font-weight: 700;
        color: #333;
    }

    .empty-product p {
        color: #888;
        font-size: 13px;
    }

    /* PAGINATION */
    .catalog-pagination {
        margin-top: 45px;
    }

    .catalog-pagination .page-link {
        color: #2D5A27;
        border-color: #e5e9e2;
    }

    .catalog-pagination .active .page-link {
        background: #2D5A27;
        border-color: #2D5A27;
        color: #fff;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .catalog-page {
            padding: 30px 0 45px;
        }

        .catalog-container {
            padding-left: 15px;
            padding-right: 15px;
        }

        .catalog-heading h2 {
            font-size: 25px;
        }

        .filter-card {
            padding: 16px;
        }

        .product-image {
            height: 165px;
        }

        .product-card .card-body {
            padding: 12px;
        }

        .product-name {
            font-size: 13px;
            min-height: 40px;
        }

        .product-price {
            font-size: 15px;
        }

        .catalog-toolbar h5 {
            font-size: 16px;
        }

        .product-count {
            font-size: 11px;
        }
    }

    @media (max-width: 400px) {
        .product-image {
            height: 140px;
        }

        .product-count {
            max-width: 110px;
            text-align: right;
        }
    }
</style>