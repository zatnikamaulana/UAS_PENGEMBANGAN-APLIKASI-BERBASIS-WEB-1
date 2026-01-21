<?= $this->extend('user/layout/v_template_user') ?>

<?= $this->section('content') ?>


<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url(<?= base_url() ?>front-end/img/carousel-bg-2.jpg);">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Mekanik</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Mekanik</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->


<!-- Team Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase">// Mekanik //</h6>
            <h1 class="mb-5">Daftar Mekanik Kami</h1>
        </div>

        <div class="row g-4">
            <!-- Mekanik 1 -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-1.jpg" alt="">
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Irwan Kurniawan</h5>
                        <small>Mekanik Mesin</small>
                    </div>
                </div>
            </div>

            <!-- Mekanik 2 -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-2.jpg" alt="">
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Ryan Adryana</h5>
                        <small>Mekanik Kelistrikan</small>
                    </div>
                </div>
            </div>

            <!-- Mekanik 3 -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-3.jpg" alt="">
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Zatnika Maulana</h5>
                        <small>Spesialis Lampu LED & BiLED</small>
                    </div>
                </div>
            </div>

            <!-- Mekanik 4 -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-4.jpg" alt="">
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Khalif Fatul Ardi</h5>
                        <small>Mekanik Umum</small>
                    </div>
                </div>
            </div>

            <!-- Mekanik 5 -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-1.jpg" alt="">
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Andi Pratama</h5>
                        <small>Servis Rem & Kaki-Kaki</small>
                    </div>
                </div>
            </div>

            <!-- Mekanik 6 -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-2.jpg" alt="">
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Budi Santoso</h5>
                        <small>Spesialis AC Mobil</small>
                    </div>
                </div>
            </div>

            <!-- Mekanik 7 -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-3.jpg" alt="">
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Rizky Saputra</h5>
                        <small>Instalasi Aksesori Mobil</small>
                    </div>
                </div>
            </div>

            <!-- Mekanik 8 -->
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.8s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-4.jpg" alt="">
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Fajar Nugraha</h5>
                        <small>Servis Berkala</small>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Team End -->



<?= $this->endSection() ?>