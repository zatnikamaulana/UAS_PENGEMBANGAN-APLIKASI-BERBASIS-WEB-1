<?= $this->extend('user/layout/v_template_user') ?>

<?= $this->section('content') ?>



<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url(<?= base_url() ?>front-end/img/carousel-bg-1.jpg);">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Kontak</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Kontak</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->


<!-- Contact Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase">// Hubungi Kami //</h6>
            <h1 class="mb-5">Konsultasi & Booking Bengkel</h1>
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