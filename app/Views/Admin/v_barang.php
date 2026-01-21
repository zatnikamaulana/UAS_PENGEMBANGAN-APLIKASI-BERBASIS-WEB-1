<?= $this->extend('admin/layout/v_template_admin') ?>

<?= $this->section('content') ?>

</div>
<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Data Barang</h3>
                    <p class="text-subtitle text-muted">Powerful interactive tables with datatables (jQuery required)</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Data Barang</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Basic Tables start -->
        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Data Barang</span>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                        <i class="bi bi-plus"></i> Tambah Barang
                    </button>

                </div>

                <div class="card-body">
                    <table class="table" id="table1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($barang)) : ?>
                                <?php $no = 1;
                                foreach ($barang as $b) : ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($b['nama_barang']) ?></td>
                                        <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                                        <td><?= $b['stok'] ?></td>
                                        <td>
                                            <?php if ($b['status'] == 'aktif') : ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else : ?>
                                                <span class="badge bg-danger">Nonaktif</span>
                                            <?php endif ?>
                                        </td>
                                        <td>
                                            <?php if ($b['foto']) : ?>
                                                <img src="<?= base_url('uploads/barang/' . $b['foto']) ?>" width="60">
                                            <?php else : ?>
                                                <span class="text-muted">No Image</span>
                                            <?php endif ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-warning btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit<?= $b['id_barang'] ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <button class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapus<?= $b['id_barang'] ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="modalEdit<?= $b['id_barang'] ?>" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <form action="<?= base_url('admin/barang/update') ?>" method="post" enctype="multipart/form-data">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="id_barang" value="<?= $b['id_barang'] ?>">

                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Barang</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="row">

                                                                <div class="col-md-6 mb-3">
                                                                    <label>Nama Barang</label>
                                                                    <input type="text" name="nama_barang" class="form-control"
                                                                        value="<?= $b['nama_barang'] ?>" required>
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <label>Harga</label>
                                                                    <input type="number" name="harga" class="form-control"
                                                                        value="<?= $b['harga'] ?>" required>
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <label>Stok</label>
                                                                    <input type="number" name="stok" class="form-control"
                                                                        value="<?= $b['stok'] ?>">
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <label>Status</label>
                                                                    <select name="status" class="form-select">
                                                                        <option value="aktif" <?= $b['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                                                        <option value="nonaktif" <?= $b['status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-12 mb-3">
                                                                    <label>Deskripsi</label>
                                                                    <textarea name="deskripsi" class="form-control"><?= $b['deskripsi'] ?></textarea>
                                                                </div>

                                                                <div class="col-md-12 mb-3">
                                                                    <label>Foto (kosongkan jika tidak diganti)</label>
                                                                    <input type="file" name="foto" class="form-control">
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-warning">
                                                                <i class="bi bi-save"></i> Update
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal Hapus -->
                                        <div class="modal fade" id="modalHapus<?= $b['id_barang'] ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="<?= base_url('admin/barang/delete') ?>" method="post">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="id_barang" value="<?= $b['id_barang'] ?>">

                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Hapus Barang</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <p>Yakin ingin menghapus barang:</p>
                                                            <strong><?= $b['nama_barang'] ?></strong> ?
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="bi bi-trash"></i> Hapus
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </tr>
                                <?php endforeach ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        Data barang belum tersedia
                                    </td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </section>
        <!-- Basic Tables end -->
    </div>
    <!-- Modal Tambah Barang -->
    <div class="modal fade" id="modalTambahBarang" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="<?= base_url('admin/barang/store') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Harga</label>
                                <input type="number" name="harga" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Stok</label>
                                <input type="number" name="stok" class="form-control" value="0">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Status</label>
                                <select name="status" class="form-select">
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control"></textarea>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Foto Barang</label>
                                <input type="file" name="foto" class="form-control">
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>





    <?= $this->endSection() ?>