<?= $this->extend('user/layout/v_template_user') ?>

<?= $this->section('content') ?>



<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url(<?= base_url() ?>front-end/img/carousel-bg-2.jpg);">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Layanan</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Layanan</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->


<!-- Service Start -->
<div class="container-xxl service py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase">// Layanan Kami //</h6>
            <h1 class="mb-5">Layanan Bengkel Profesional</h1>
        </div>
        <div class="row g-4 wow fadeInUp" data-wow-delay="0.3s">
            <div class="col-lg-4">
                <div class="nav w-100 nav-pills me-4">
                    <?php foreach ($jasa as $i => $j) : ?>
                        <button
                            class="nav-link w-100 d-flex align-items-center text-start p-4 mb-4 <?= $i == 0 ? 'active' : '' ?>"
                            data-bs-toggle="pill"
                            data-bs-target="#tab-pane-<?= $j['id_jasa'] ?>"
                            type="button">
                            <i class="fa fa-tools fa-2x me-3"></i>
                            <h4 class="m-0"><?= esc($j['nama_jasa']) ?></h4>
                        </button>
                    <?php endforeach ?>
                </div>
            </div>


            <div class="col-lg-8">
                <div class="tab-content w-100">

                    <?php foreach ($jasa as $i => $j) : ?>
                        <div class="tab-pane fade <?= $i == 0 ? 'show active' : '' ?>"
                            id="tab-pane-<?= $j['id_jasa'] ?>">

                            <div class="row g-4">
                                <div class="col-md-6" style="min-height: 350px;">
                                    <div class="position-relative h-100">
                                        <img class="position-absolute img-fluid w-100 h-100"
                                            src="<?= base_url('uploads/jasa/' . $j['foto']) ?>"
                                            style="object-fit: cover;" alt="">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h3 class="mb-3"><?= esc($j['nama_jasa']) ?></h3>

                                    <p class="mb-4">
                                        <?= esc($j['deskripsi']) ?>
                                    </p>

                                    <p>
                                        <i class="fa fa-clock text-success me-3"></i>
                                        Estimasi: <?= esc($j['estimasi_waktu']) ?>
                                    </p>

                                    <p>
                                        <i class="fa fa-money-bill text-success me-3"></i>
                                        Harga: <strong>Rp <?= number_format($j['harga'], 0, ',', '.') ?></strong>
                                    </p>

                                    <a href="<?= base_url('kontak') ?>" class="btn btn-primary py-3 px-5 mt-3">
                                        Konsultasi Sekarang
                                        <i class="fa fa-arrow-right ms-3"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>

                </div>
            </div>

        </div>
    </div>
</div>
<!-- Service End -->


<?= $this->endSection() ?>