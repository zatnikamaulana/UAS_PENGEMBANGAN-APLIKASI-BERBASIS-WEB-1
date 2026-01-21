    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Gheza Auto Garage | Website</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Favicon -->
        <link href="<?= base_url() ?>front-end/img/favicon.ico" rel="icon">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700&family=Ubuntu:wght@400;500&display=swap" rel="stylesheet">

        <!-- Icon Font Stylesheet -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="<?= base_url() ?>front-end/lib/animate/animate.min.css" rel="stylesheet">

        <!-- Customized Bootstrap Stylesheet -->
        <link href="<?= base_url() ?>front-end/css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="<?= base_url() ?>front-end/css/style.css" rel="stylesheet">

    </head>

    <body>
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Topbar Start -->
        <div class="container-fluid bg-light p-0">
            <div class="row gx-0 d-none d-lg-flex">
                <div class="col-lg-7 px-5 text-start">
                    <div class="h-100 d-inline-flex align-items-center py-3 me-4">
                        <small class="fa fa-map-marker-alt text-primary me-2"></small>
                        <small>Onewila
                            Kec. Ranomeeto
                            Kabupaten Konawe Selatan
                            Sulawesi Tenggara</small>
                    </div>
                    <div class="h-100 d-inline-flex align-items-center py-3">
                        <small class="far fa-clock text-primary me-2"></small>
                        <small>Senin - Sabtu : 09.00 AM - 09.00 PM</small>
                    </div>
                </div>
                <div class="col-lg-5 px-5 text-end">
                    <div class="h-100 d-inline-flex align-items-center py-3 me-4">
                        <small class="fa fa-phone-alt text-primary me-2"></small>
                        <small>+012 345 6789</small>
                    </div>
                    <div class="h-100 d-inline-flex align-items-center">
                        <a class="btn btn-sm-square bg-white text-primary me-1" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-sm-square bg-white text-primary me-1" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-sm-square bg-white text-primary me-1" href=""><i class="fab fa-linkedin-in"></i></a>
                        <a class="btn btn-sm-square bg-white text-primary me-0" href=""><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->


        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
            <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
                <h2 class="m-0 text-primary"><i class="fa fa-car me-3"></i>Gheza Auto Garage</h2>
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="<?= base_url('/') ?>" class="nav-item nav-link active">Home</a>
                    <a href="<?= base_url('about') ?>" class="nav-item nav-link">Tentang</a>
                    <a href="<?= base_url('layanan') ?>" class="nav-item nav-link">Layanan</a>
                    <a href="<?= base_url('project') ?>" class="nav-item nav-link">Project</a>
                    <a href="<?= base_url('Produk') ?>" class="nav-item nav-link">Produk</a>
                    <a href="<?= base_url('mekanik') ?>" class="nav-item nav-link">Mekanik</a>
                    <a href="<?= base_url('kontak') ?>" class="nav-item nav-link">Kontak</a>
                    <a href="<?= base_url('login') ?>" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Masuk Admin<i class="fa fa-arrow-right ms-3"></i></a>
                </div>
            </div>

        </nav>
        <!-- Navbar End -->



        <?= $this->renderSection('content') ?>



        <!-- Footer Start -->
        <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">

                    <!-- Alamat & Kontak -->
                    <div class="col-lg-3 col-md-6">
                        <h4 class="text-light mb-4">Alamat Bengkel</h4>
                        <p class="mb-2">
                            <i class="fa fa-map-marker-alt me-3"></i>
                            Jl. Raya Bengkel No. 123, Indonesia
                        </p>
                        <p class="mb-2">
                            <i class="fa fa-phone-alt me-3"></i>
                            08xx-xxxx-xxxx
                        </p>
                        <p class="mb-2">
                            <i class="fa fa-envelope me-3"></i>
                            bengkel@email.com
                        </p>
                        <div class="d-flex pt-2">
                            <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-whatsapp"></i></a>
                            <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>

                    <!-- Jam Operasional -->
                    <div class="col-lg-3 col-md-6">
                        <h4 class="text-light mb-4">Jam Operasional</h4>
                        <h6 class="text-light">Senin - Jumat</h6>
                        <p class="mb-4">09.00 - 21.00</p>
                        <h6 class="text-light">Sabtu - Minggu</h6>
                        <p class="mb-0">09.00 - 17.00</p>
                    </div>

                    <!-- Layanan -->
                    <div class="col-lg-3 col-md-6">
                        <h4 class="text-light mb-4">Layanan Kami</h4>
                        <a class="btn btn-link" href="#">Diagnosa Kelistrikan</a>
                        <a class="btn btn-link" href="#">Instalasi LED & BiLED</a>
                        <a class="btn btn-link" href="#">Servis & Perbaikan Kendaraan</a>
                        <a class="btn btn-link" href="#">Modifikasi Pencahayaan</a>
                        <a class="btn btn-link" href="#">Aksesoris & Kelistrikan</a>
                    </div>

                    <!-- Info Singkat -->
                    <div class="col-lg-3 col-md-6">
                        <h4 class="text-light mb-4">Tentang Bengkel</h4>
                        <p>
                            Bengkel profesional yang melayani servis kendaraan,
                            kelistrikan, serta modifikasi lampu LED & BiLED
                            dengan hasil rapi, aman, dan bergaransi.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Copyright -->
            <div class="container">
                <div class="copyright">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                            &copy; <a class="border-bottom" href="#">Bengkel Profesional</a>, All Rights Reserved.
                            <br>
                            Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a>
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <div class="footer-menu">
                                <a href="<?= base_url('/') ?>">Home</a>
                                <a href="#services">Services</a>
                                <a href="#contact">Contact</a>
                                <a href="#faq">FAQ</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20ingin%20servis%20mobil"
            class="whatsapp-float"
            target="_blank">
            <i class="fab fa-whatsapp"></i>
        </a>

        <!-- Footer End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
            <i class="bi bi-arrow-up"></i>
        </a>

        <!-- JavaScript Libraries -->
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="<?= base_url() ?>front-end/lib/wow/wow.min.js"></script>
        <script src="<?= base_url() ?>front-end/lib/easing/easing.min.js"></script>
        <script src="<?= base_url() ?>front-end/lib/waypoints/waypoints.min.js"></script>

        <!-- Template Javascript -->
        <script src="<?= base_url() ?>front-end/js/main.js"></script>
    </body>
    <style>
        .whatsapp-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #25D366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            text-align: center;
            font-size: 32px;
            line-height: 60px;
            z-index: 999;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .whatsapp-float:hover {
            color: white;
            background-color: #1ebe5d;
        }

        /* CARD */
        .project-card {
            background: #f8f9fa;
            border-radius: 6px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        /* IMAGE */
        .project-img {
            width: 100%;
            height: 200px;
            /* INI KUNCI UTAMA */
            overflow: hidden;
        }

        .project-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* BIAR SERAGAM */
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .project-img img:hover {
            transform: scale(1.05);
        }

        /* BODY */
        .project-body {
            padding: 15px;
            flex-grow: 1;
        }

        .project-body h5 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .product-card {
            background: #f8f9fa;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .product-img {
            height: 200px;
            overflow: hidden;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .product-img img:hover {
            transform: scale(1.05);
        }

        .product-body {
            padding: 15px;
        }
    </style>

    </html>