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
                <div class="col-12 col-md-6">
                    <h3>Data Jasa</h3>
                    <p class="text-subtitle text-muted">Manajemen data jasa bengkel</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Data Jasa</span>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJasa">
                        <i class="bi bi-plus"></i> Tambah Jasa
                    </button>
                </div>

                <div class="card-body">
                    <table class="table" id="table1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Jasa</th>
                                <th>Harga</th>
                                <th>Estimasi Waktu</th>
                                <th>Status</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($jasa)) : ?>
                                <?php $no = 1;
                                foreach ($jasa as $j) : ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($j['nama_jasa']) ?></td>
                                        <td>Rp <?= number_format($j['harga'], 0, ',', '.') ?></td>
                                        <td><?= $j['estimasi_waktu'] ?? '-' ?></td>
                                        <td>
                                            <?= $j['status'] == 'aktif'
                                                ? '<span class="badge bg-success">Aktif</span>'
                                                : '<span class="badge bg-danger">Nonaktif</span>' ?>
                                        </td>
                                        <td>
                                            <?php if ($j['foto']) : ?>
                                                <img src="<?= base_url('uploads/jasa/' . $j['foto']) ?>" width="60">
                                            <?php else : ?>
                                                <span class="text-muted">No Image</span>
                                            <?php endif ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-warning btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit<?= $j['id_jasa'] ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <button class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapus<?= $j['id_jasa'] ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="modalEdit<?= $j['id_jasa'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <form action="<?= base_url('admin/jasa/update') ?>" method="post" enctype="multipart/form-data">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id_jasa" value="<?= $j['id_jasa'] ?>">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Jasa</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label>Nama Jasa</label>
                                                                <input type="text" name="nama_jasa" class="form-control"
                                                                    value="<?= $j['nama_jasa'] ?>" required>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label>Harga</label>
                                                                <input type="number" name="harga" class="form-control"
                                                                    value="<?= $j['harga'] ?>" required>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label>Estimasi Waktu</label>
                                                                <input type="text" name="estimasi_waktu" class="form-control"
                                                                    value="<?= $j['estimasi_waktu'] ?>">
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label>Status</label>
                                                                <select name="status" class="form-select">
                                                                    <option value="aktif" <?= $j['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                                                    <option value="nonaktif" <?= $j['status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-12 mb-3">
                                                                <label>Deskripsi</label>
                                                                <textarea name="deskripsi" class="form-control"><?= $j['deskripsi'] ?></textarea>
                                                            </div>

                                                            <div class="col-md-12 mb-3">
                                                                <label>Foto (opsional)</label>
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
                                    <div class="modal fade" id="modalHapus<?= $j['id_jasa'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="<?= base_url('admin/jasa/delete') ?>" method="post">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id_jasa" value="<?= $j['id_jasa'] ?>">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Hapus Jasa</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        Yakin ingin menghapus jasa:
                                                        <strong><?= $j['nama_jasa'] ?></strong> ?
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

                                <?php endforeach ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Data jasa belum tersedia</td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambahJasa" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="<?= base_url('admin/jasa/store') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Jasa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Nama Jasa</label>
                                <input type="text" name="nama_jasa" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Harga</label>
                                <input type="number" name="harga" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Estimasi Waktu</label>
                                <input type="text" name="estimasi_waktu" class="form-control">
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
                                <label>Foto</label>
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