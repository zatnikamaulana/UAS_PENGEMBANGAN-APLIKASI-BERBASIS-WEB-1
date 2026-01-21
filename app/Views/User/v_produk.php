<?= $this->extend('user/layout/v_template_user') ?>

<?= $this->section('content') ?>


<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url(<?= base_url() ?>front-end/img/carousel-bg-2.jpg);">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Produk</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Produk</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->


<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-primary text-uppercase">// Produk //</h6>
            <h1>Daftar Produk Kami</h1>
        </div>

        <div class="row g-4">

            <?php foreach ($produk as $p) : ?>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card h-100">

                        <div class="product-img">
                            <img src="<?= base_url('uploads/barang/' . $p['foto']) ?>"
                                alt="<?= esc($p['nama_barang']) ?>"
                                data-bs-toggle="modal"
                                data-bs-target="#modalProduk<?= $p['id_barang'] ?>">
                        </div>

                        <div class="product-body text-center">
                            <h5><?= esc($p['nama_barang']) ?></h5>
                            <span class="text-primary fw-bold">
                                Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                            </span>
                        </div>

                    </div>
                </div>

                <!-- MODAL PRODUK -->
                <div class="modal fade" id="modalProduk<?= $p['id_barang'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title"><?= esc($p['nama_barang']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <img class="img-fluid mb-3"
                                    src="<?= base_url('uploads/barang/' . $p['foto']) ?>">

                                <p><?= esc($p['deskripsi']) ?></p>

                                <ul class="list-unstyled">
                                    <li><strong>Harga:</strong> Rp <?= number_format($p['harga'], 0, ',', '.') ?></li>
                                    <li><strong>Stok:</strong> <?= $p['stok'] ?></li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach ?>

        </div>
    </div>
</div>




<?= $this->endSection() ?>