<?= $this->extend('user/layout/v_template_user') ?>

<?= $this->section('content') ?>


<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url(<?= base_url() ?>front-end/img/carousel-bg-2.jpg);">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Project</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Project</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->


<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase">// Project //</h6>
            <h1 class="mb-5">Daftar Project Kami</h1>
        </div>

        <div class="row g-4">

            <?php foreach ($project as $p) : ?>
                <div class="col-lg-3 col-md-6">
                    <div class="project-card h-100">

                        <div class="project-img">
                            <img
                                src="<?= base_url('uploads/project/' . $p['foto']) ?>"
                                alt="<?= esc($p['judul_project']) ?>"
                                data-bs-toggle="modal"
                                data-bs-target="#modalProject<?= $p['id_project'] ?>">
                        </div>

                        <div class="project-body text-center">
                            <h5><?= esc($p['judul_project']) ?></h5>
                            <small><?= date('d M Y', strtotime($p['tanggal'])) ?></small>
                        </div>

                    </div>
                </div>

                <!-- MODAL -->
                <div class="modal fade" id="modalProject<?= $p['id_project'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><?= esc($p['judul_project']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <img class="img-fluid mb-3"
                                    src="<?= base_url('uploads/project/' . $p['foto']) ?>">
                                <p><?= esc($p['deskripsi']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>

        </div>

    </div>
</div>



<?= $this->endSection() ?>