<?= $this->extend('user/layout/v_template_user') ?>

<?= $this->section('content') ?>



<!-- Carousel Start -->
<div class="container-fluid p-0 mb-5">
    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

            <!-- Slide 1 : Kelistrikan Mobil -->
            <div class="carousel-item active">
                <img class="w-100" src="<?= base_url() ?>front-end/img/carousel-bg-1.jpg" alt="Kelistrikan Mobil">
                <div class="carousel-caption d-flex align-items-center">
                    <div class="container">
                        <div class="row align-items-center justify-content-center justify-content-lg-start">
                            <div class="col-10 col-lg-7 text-center text-lg-start">
                                <h6 class="text-white text-uppercase mb-3 animated slideInDown">
                                    // Kelistrikan Mobil //
                                </h6>
                                <h1 class="display-3 text-white mb-4 pb-3 animated slideInDown">
                                    Spesialis Kelistrikan Mobil Profesional
                                </h1>
                                <p class="text-white mb-4 animated slideInDown">
                                    Perbaikan aki, starter, lampu, kabel, sekring, hingga ECU ringan
                                    dengan diagnosa akurat dan aman.
                                </p>
                                <a href="<?= base_url('kontak') ?>"
                                    class="btn btn-primary py-3 px-5 animated slideInDown">
                                    Konsultasi Sekarang<i class="fa fa-arrow-right ms-3"></i>
                                </a>
                            </div>
                            <div class="col-lg-5 d-none d-lg-flex animated zoomIn">
                                <img class="img-fluid" src="<?= base_url() ?>front-end/img/mobil-1.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 : Servis & Perbaikan Mobil -->
            <div class="carousel-item">
                <img class="w-100" src="<?= base_url() ?>front-end/img/carousel-bg-2.jpg" alt="Servis Mobil">
                <div class="carousel-caption d-flex align-items-center">
                    <div class="container">
                        <div class="row align-items-center justify-content-center justify-content-lg-start">
                            <div class="col-10 col-lg-7 text-center text-lg-start">
                                <h6 class="text-white text-uppercase mb-3 animated slideInDown">
                                    // Servis & Perbaikan //
                                </h6>
                                <h1 class="display-3 text-white mb-4 pb-3 animated slideInDown">
                                    Servis & Perbaikan Mobil Terpercaya
                                </h1>
                                <p class="text-white mb-4 animated slideInDown">
                                    Servis ringan hingga perbaikan komponen kendaraan
                                    untuk menjaga performa dan keamanan berkendara.
                                </p>
                                <a href="<?= base_url('layanan') ?>"
                                    class="btn btn-primary py-3 px-5 animated slideInDown">
                                    Lihat Layanan<i class="fa fa-arrow-right ms-3"></i>
                                </a>
                            </div>
                            <div class="col-lg-5 d-none d-lg-flex animated zoomIn">
                                <img class="img-fluid" src="<?= base_url() ?>front-end/img/mobil-2.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 : Lampu LED & BiLED -->
            <div class="carousel-item">
                <img class="w-100" src="<?= base_url() ?>front-end/img/bg-1.jpeg" alt="Lampu BiLED">
                <div class="carousel-caption d-flex align-items-center">
                    <div class="container">
                        <div class="row align-items-center justify-content-center justify-content-lg-start">
                            <div class="col-10 col-lg-7 text-center text-lg-start">
                                <h6 class="text-white text-uppercase mb-3 animated slideInDown">
                                    // Lampu LED & BiLED //
                                </h6>
                                <h1 class="display-3 text-white mb-4 pb-3 animated slideInDown">
                                    Instalasi Lampu LED & BiLED
                                </h1>
                                <p class="text-white mb-4 animated slideInDown">
                                    Pemasangan LED, BiLED, projector & DRL
                                    dengan cahaya fokus, rapi, dan aman.
                                </p>
                                <a href="<?= base_url('kontak') ?>"
                                    class="btn btn-primary py-3 px-5 animated slideInDown">
                                    Pasang Sekarang<i class="fa fa-arrow-right ms-3"></i>
                                </a>
                            </div>
                            <div class="col-lg-5 d-none d-lg-flex animated zoomIn">
                                <img class="img-fluid" src="<?= base_url() ?>front-end/img/mobil-3.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4 : Upgrade & Modifikasi Mobil -->
            <div class="carousel-item">
                <img class="w-100" src="<?= base_url() ?>front-end/img/bg-4.jpeg" alt="Upgrade Mobil">
                <div class="carousel-caption d-flex align-items-center">
                    <div class="container">
                        <div class="row align-items-center justify-content-center justify-content-lg-start">
                            <div class="col-10 col-lg-7 text-center text-lg-start">
                                <h6 class="text-white text-uppercase mb-3 animated slideInDown">
                                    // Upgrade & Modifikasi //
                                </h6>
                                <h1 class="display-3 text-white mb-4 pb-3 animated slideInDown">
                                    Upgrade & Modifikasi Mobil
                                </h1>
                                <p class="text-white mb-4 animated slideInDown">
                                    Upgrade pencahayaan dan aksesoris mobil
                                    untuk tampilan modern dan fungsional.
                                </p>
                                <a href="<?= base_url('layanan') ?>"
                                    class="btn btn-primary py-3 px-5 animated slideInDown">
                                    Lihat Detail<i class="fa fa-arrow-right ms-3"></i>
                                </a>
                            </div>
                            <div class="col-lg-5 d-none d-lg-flex animated zoomIn">
                                <img class="img-fluid" src="<?= base_url() ?>front-end/img/mobil-4.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button"
            data-bs-target="#header-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button"
            data-bs-target="#header-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>
<!-- Carousel End -->


<!-- About Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 pt-4" style="min-height: 400px;">
                <div class="position-relative h-100 wow fadeIn" data-wow-delay="0.1s">
                    <img class="position-absolute img-fluid w-100 h-100" src="<?= base_url() ?>front-end/img/about.jpg" style="object-fit: cover;" alt="">
                    <div class="position-absolute top-0 end-0 mt-n4 me-n4 py-4 px-5" style="background: rgba(0, 0, 0, .08);">
                        <h1 class="display-4 text-white mb-0">15 <span class="fs-4">Years</span></h1>
                        <h4 class="text-white">Experience</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h6 class="text-primary text-uppercase">// Tentang Kami //</h6>
                <h1 class="mb-4">
                    <span class="text-primary">Bengkel Kami</span> Solusi Tepat Kendaraan Anda
                </h1>

                <p class="mb-4">
                    Kami adalah bengkel profesional yang melayani perbaikan kendaraan,
                    spesialis kelistrikan, serta instalasi dan modifikasi lampu LED & BiLED.
                    Dikerjakan oleh teknisi berpengalaman dengan hasil rapi, aman, dan bergaransi.
                </p>

                <div class="row g-4 mb-3 pb-3">
                    <div class="col-12 wow fadeIn" data-wow-delay="0.1s">
                        <div class="d-flex">
                            <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width: 45px; height: 45px;">
                                <span class="fw-bold text-secondary">01</span>
                            </div>
                            <div class="ps-3">
                                <h6>Teknisi Profesional & Berpengalaman</h6>
                                <span>Menangani servis kendaraan dan kelistrikan dengan standar tinggi</span>

                            </div>
                        </div>
                    </div>
                    <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                        <div class="d-flex">
                            <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width: 45px; height: 45px;">
                                <span class="fw-bold text-secondary">02</span>
                            </div>
                            <div class="ps-3">
                                <h6>Spesialis Kelistrikan & LED</h6>
                                <span>Instalasi lampu LED, BiLED, DRL, dan sistem kelistrikan lainnya</span>

                            </div>
                        </div>
                    </div>
                    <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                        <div class="d-flex">
                            <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width: 45px; height: 45px;">
                                <span class="fw-bold text-secondary">03</span>
                            </div>
                            <div class="ps-3">
                                <h6>Pengerjaan Rapi & Bergaransi</h6>
                                <span>Keamanan dan kepuasan pelanggan adalah prioritas utama kami</span>

                            </div>
                        </div>
                    </div>
                </div>
                <a href="" class="btn btn-primary py-3 px-5">Read More<i class="fa fa-arrow-right ms-3"></i></a>
            </div>
        </div>
    </div>
</div>
<!-- About End -->


<!-- LAYANAN -->
<div class="container-xxl service py-5">
    <div class="container">

        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase">// LAYANAN KAMI//</h6>
            <h1 class="mb-5">Layanan Bengkel Profesional</h1>
        </div>

        <?php if (!empty($jasa)) : ?>
            <div class="row g-4 wow fadeInUp" data-wow-delay="0.3s">

                <!-- TAB MENU -->
                <div class="col-lg-4">
                    <div class="nav w-100 nav-pills me-4">
                        <?php foreach ($jasa as $i => $j): ?>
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

                <!-- TAB CONTENT -->
                <div class="col-lg-8">
                    <div class="tab-content w-100">

                        <?php foreach ($jasa as $i => $j): ?>
                            <div
                                class="tab-pane fade <?= $i == 0 ? 'show active' : '' ?>"
                                id="tab-pane-<?= $j['id_jasa'] ?>">

                                <div class="row g-4">
                                    <div class="col-md-6" style="min-height:350px;">
                                        <div class="position-relative h-100">
                                            <img
                                                class="position-absolute img-fluid w-100 h-100"
                                                src="<?= base_url('uploads/jasa/' . $j['foto']) ?>"
                                                style="object-fit: cover;"
                                                alt="<?= esc($j['nama_jasa']) ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <h3 class="mb-3"><?= esc($j['nama_jasa']) ?></h3>

                                        <p class="mb-4">
                                            <?= esc($j['deskripsi']) ?>
                                        </p>

                                        <p>
                                            <i class="fa fa-clock text-success me-2"></i>
                                            Estimasi: <?= esc($j['estimasi_waktu']) ?>
                                        </p>

                                        <p>
                                            <i class="fa fa-money-bill text-success me-2"></i>
                                            Harga: Rp <?= number_format($j['harga'], 0, ',', '.') ?>
                                        </p>

                                        <a href="<?= base_url('kontak') ?>" class="btn btn-primary py-3 px-5 mt-3">
                                            Pesan Sekarang <i class="fa fa-arrow-right ms-3"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        <?php endforeach ?>

                    </div>
                </div>

            </div>
        <?php else : ?>
            <div class="text-center">
                <p class="text-muted">Layanan belum tersedia.</p>
            </div>
        <?php endif ?>

    </div>
</div>
<!-- LAYANAN -->



<!-- MEKANIK -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase">// Our Technicians //</h6>
            <h1 class="mb-5">Our Expert Technicians</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-1.jpg" alt="">
                        <div class="team-overlay position-absolute start-0 top-0 w-100 h-100">
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Full Name</h5>
                        <small>Designation</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-2.jpg" alt="">
                        <div class="team-overlay position-absolute start-0 top-0 w-100 h-100">
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Full Name</h5>
                        <small>Designation</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-3.jpg" alt="">
                        <div class="team-overlay position-absolute start-0 top-0 w-100 h-100">
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Full Name</h5>
                        <small>Designation</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                <div class="team-item">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="<?= base_url() ?>front-end/img/team-4.jpg" alt="">
                        <div class="team-overlay position-absolute start-0 top-0 w-100 h-100">
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-square mx-1" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="bg-light text-center p-4">
                        <h5 class="fw-bold mb-0">Full Name</h5>
                        <small>Designation</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- MEKANIK -->


<!-- Contact Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase">// Hubungi Kami//</h6>
            <h1 class="mb-5">Konsultasi dan Boking Bengkel</h1>
        </div>
        <div class="row g-4">
            <div class="col-12">
                <div class="row gy-4">

                    <div class="col-md-4">
                        <div class="bg-light d-flex flex-column justify-content-center p-4">
                            <h5 class="text-uppercase">// Booking Servis //</h5>
                            <p class="m-0">
                                <i class="fa fa-phone-alt text-primary me-2"></i>
                                08xx-xxxx-xxxx
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="bg-light d-flex flex-column justify-content-center p-4">
                            <h5 class="text-uppercase">// WhatsApp //</h5>
                            <p class="m-0">
                                <i class="fab fa-whatsapp text-primary me-2"></i>
                                08xx-xxxx-xxxx
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="bg-light d-flex flex-column justify-content-center p-4">
                            <h5 class="text-uppercase">// Email //</h5>
                            <p class="m-0">
                                <i class="fa fa-envelope text-primary me-2"></i>
                                bengkel@email.com
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Maps -->
            <div class="col-md-6 wow fadeIn" data-wow-delay="0.1s">
                <iframe class="position-relative rounded w-100 h-100"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3001156.4288297426!2d-78.01371936852176!3d42.72876761954724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4ccc4bf0f123a5a9%3A0xddcfc6c1de189567!2sNew%20York%2C%20USA!5e0!3m2!1sen!2sbd!4v1603794290143!5m2!1sen!2sbd"
                    frameborder="0"
                    style="min-height: 350px; border:0;"
                    allowfullscreen=""
                    aria-hidden="false"
                    tabindex="0">
                </iframe>
            </div>

            <!-- Contact Form -->
            <div class="col-md-6">
                <div class="wow fadeInUp" data-wow-delay="0.2s">
                    <h4 class="mb-4">
                        Silakan hubungi kami untuk konsultasi servis, kelistrikan,
                        atau modifikasi lampu LED & BiLED kendaraan Anda.
                    </h4>
                    <form>
                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" placeholder="Nama Anda">
                                    <label for="name">Nama Lengkap</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="phone" placeholder="No WhatsApp">
                                    <label for="phone">No. WhatsApp</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject" placeholder="Jenis Layanan">
                                    <label for="subject">Jenis Layanan</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" id="message"
                                        placeholder="Pesan" style="height:100px"></textarea>
                                    <label for="message">Pesan / Keluhan</label>
                                </div>
                            </div>

                            <!-- BUTTON -->
                            <div class="col-md-6">
                                <button class="btn btn-primary w-100 py-3" type="submit">
                                    Kirim Pesan
                                </button>
                            </div>

                            <div class="col-md-6">
                                <a href="https://wa.me/6281234567890"
                                    target="_blank"
                                    class="btn btn-success w-100 py-3 d-flex align-items-center justify-content-center">
                                    <i class="fab fa-whatsapp fa-lg me-2"></i>
                                    Chat WhatsApp
                                </a>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
<!-- Contact End -->

<?= $this->endSection() ?>