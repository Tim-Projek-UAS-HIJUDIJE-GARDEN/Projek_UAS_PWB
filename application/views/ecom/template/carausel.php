
<style>
    :root {
        --garden-primary: #2D5A27;
        --garden-dark: #1E401B;
        --garden-light: #EAF1E8;
    }

    /* CONTAINER CAROUSEL */
    .garden-carousel-container {
        max-width: 1200px;
        margin: 25px auto 35px;
        padding: 0 15px;
    }

    /* AREA CAROUSEL */
    .garden-carousel {
        border-radius: 15px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 8px 25px rgba(45, 90, 39, .16);
        background: var(--garden-dark);
    }

    /* UKURAN GAMBAR */
    .garden-carousel .carousel-item {
        height: 500px;
        background: var(--garden-dark);
    }

    .garden-carousel .carousel-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    /* EFEK GELAP DI BAGIAN BAWAH FOTO */
    .garden-carousel .carousel-item::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(20, 45, 20, .75),
            transparent 55%
        );
        pointer-events: none;
    }

    /* CAPTION */
    .garden-carousel .carousel-caption {
        z-index: 2;
        bottom: 45px;
        padding: 25px;
    }

    .garden-carousel .carousel-caption h3 {
        font-size: 28px;
        font-weight: 700;
        color: #FFFFFF;
        text-shadow: 0 2px 5px rgba(0,0,0,.4);
    }

    .garden-carousel .carousel-caption p {
        color: #FFFFFF;
        font-size: 15px;
        margin-bottom: 0;
        text-shadow: 0 1px 4px rgba(0,0,0,.5);
    }

    /* INDIKATOR */
    .garden-carousel .carousel-indicators {
        z-index: 3;
        margin-bottom: 18px;
        gap: 5px;
    }

    .garden-carousel .carousel-indicators button {
        width: 28px;
        height: 5px;
        border: none;
        border-radius: 10px;
        background-color: #FFFFFF;
        opacity: .55;
    }

    .garden-carousel .carousel-indicators button.active {
        background-color: #A5C99A;
        opacity: 1;
        width: 40px;
    }

    /* TOMBOL PANAH */
    .garden-carousel .carousel-control-prev,
    .garden-carousel .carousel-control-next {
        z-index: 4;
        width: 8%;
        opacity: .85;
    }

    .garden-carousel .carousel-control-prev-icon,
    .garden-carousel .carousel-control-next-icon {
        background-color: var(--garden-primary);
        border-radius: 50%;
        width: 45px;
        height: 45px;
        background-size: 45%;
        padding: 12px;
    }

    .garden-carousel .carousel-control-prev:hover,
    .garden-carousel .carousel-control-next:hover {
        opacity: 1;
    }

    /* RESPONSIVE TABLET */
    @media (max-width: 768px) {
        .garden-carousel .carousel-item {
            height: 350px;
        }

        .garden-carousel .carousel-caption {
            bottom: 35px;
        }

        .garden-carousel .carousel-caption h3 {
            font-size: 21px;
        }

        .garden-carousel .carousel-caption p {
            font-size: 13px;
        }
    }

    /* RESPONSIVE HP */
    @media (max-width: 576px) {
        .garden-carousel-container {
            padding: 0 10px;
            margin-top: 15px;
        }

        .garden-carousel {
            border-radius: 10px;
        }

        .garden-carousel .carousel-item {
            height: 260px;
        }

        .garden-carousel .carousel-caption {
            display: block !important;
            bottom: 25px;
            padding: 10px;
        }

        .garden-carousel .carousel-caption h3 {
            font-size: 17px;
        }

        .garden-carousel .carousel-caption p {
            font-size: 11px;
        }

        .garden-carousel .carousel-control-prev-icon,
        .garden-carousel .carousel-control-next-icon {
            width: 32px;
            height: 32px;
        }
    }
</style>

<!-- CAROUSEL HIJUDIJE GARDEN -->
<div class="garden-carousel-container">

    <div id="carouselExampleCaptions"
         class="carousel slide garden-carousel"
         data-bs-ride="carousel"
         data-bs-interval="5000"
         data-bs-pause="hover"
         data-bs-touch="true">

        <!-- INDIKATOR -->
        <div class="carousel-indicators">

            <button type="button"
                    data-bs-target="#carouselExampleCaptions"
                    data-bs-slide-to="0"
                    class="active"
                    aria-current="true"
                    aria-label="Slide 1">
            </button>

            <button type="button"
                    data-bs-target="#carouselExampleCaptions"
                    data-bs-slide-to="1"
                    aria-label="Slide 2">
            </button>

            <button type="button"
                    data-bs-target="#carouselExampleCaptions"
                    data-bs-slide-to="2"
                    aria-label="Slide 3">
            </button>

        </div>

        <!-- GAMBAR CAROUSEL -->
        <div class="carousel-inner">

            <!-- SLIDE 1 -->
            <div class="carousel-item active">

                <img
                    src="<?= base_url('assets/gambar 1.png') ?>"
                    alt="Pembibitan HiJuDiJe Garden">

                <div class="carousel-caption">
                    <h3>Selamat Datang di HiJuDiJe Garden</h3>
                    <p>
                        Menyediakan berbagai pilihan bibit tanaman berkualitas.
                    </p>
                </div>

            </div>

            <!-- SLIDE 2 -->
            <div class="carousel-item">

                <img
                    src="<?= base_url('assets/gambar 2.png') ?>"
                    alt="Koleksi Bibit Tanaman">

                <div class="carousel-caption">
                    <h3>Beragam Pilihan Bibit Tanaman</h3>
                    <p>
                        Temukan bibit tanaman untuk kebun dan pekarangan Anda.
                    </p>
                </div>

            </div>

            <!-- SLIDE 3 -->
            <div class="carousel-item">

                <img
                    src="<?= base_url('assets/gambar 3.png') ?>"
                    alt="Tanaman HiJuDiJe Garden">

                <div class="carousel-caption">
                    <h3>Mulai Berkebun Bersama Kami</h3>
                    <p>
                        Wujudkan lingkungan yang lebih hijau bersama HiJuDiJe Garden.
                    </p>
                </div>

            </div>

        </div>

        <!-- TOMBOL SEBELUMNYA -->
        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#carouselExampleCaptions"
                data-bs-slide="prev">

            <span class="carousel-control-prev-icon"
                  aria-hidden="true">
            </span>

            <span class="visually-hidden">Previous</span>

        </button>

        <!-- TOMBOL SELANJUTNYA -->
        <button class="carousel-control-next"
                type="button"
                data-bs-target="#carouselExampleCaptions"
                data-bs-slide="next">

            <span class="carousel-control-next-icon"
                  aria-hidden="true">
            </span>

            <span class="visually-hidden">Next</span>

        </button>

    </div>

</div>