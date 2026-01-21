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
                    <h3>Data Project</h3>
                    <p class="text-subtitle text-muted">Project / portofolio bengkel</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Data Project</span>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahProject">
                        <i class="bi bi-plus"></i> Tambah Project
                    </button>
                </div>

                <div class="card-body">
                    <table class="table" id="table1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Project</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($project)) : ?>
                                <?php $no = 1;
                                foreach ($project as $p) : ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($p['judul_project']) ?></td>
                                        <td><?= $p['tanggal'] ?? '-' ?></td>
                                        <td>
                                            <?= $p['status'] == 'publish'
                                                ? '<span class="badge bg-success">Publish</span>'
                                                : '<span class="badge bg-secondary">Draft</span>' ?>
                                        </td>
                                        <td>
                                            <?php if ($p['foto']) : ?>
                                                <img src="<?= base_url('uploads/project/' . $p['foto']) ?>" width="80">
                                            <?php else : ?>
                                                <span class="text-muted">No Image</span>
                                            <?php endif ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-warning btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit<?= $p['id_project'] ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <button class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapus<?= $p['id_project'] ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="modalEdit<?= $p['id_project'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <form action="<?= base_url('admin/project/update') ?>" method="post" enctype="multipart/form-data">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id_project" value="<?= $p['id_project'] ?>">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Project</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-12 mb-3">
                                                                <label>Judul Project</label>
                                                                <input type="text" name="judul_project" class="form-control"
                                                                    value="<?= $p['judul_project'] ?>" required>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label>Tanggal</label>
                                                                <input type="date" name="tanggal" class="form-control"
                                                                    value="<?= $p['tanggal'] ?>">
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label>Status</label>
                                                                <select name="status" class="form-select">
                                                                    <option value="publish" <?= $p['status'] == 'publish' ? 'selected' : '' ?>>Publish</option>
                                                                    <option value="draft" <?= $p['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-12 mb-3">
                                                                <label>Deskripsi</label>
                                                                <textarea name="deskripsi" class="form-control"><?= $p['deskripsi'] ?></textarea>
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
                                    <div class="modal fade" id="modalHapus<?= $p['id_project'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="<?= base_url('admin/project/delete') ?>" method="post">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id_project" value="<?= $p['id_project'] ?>">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Hapus Project</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        Yakin ingin menghapus project:
                                                        <strong><?= $p['judul_project'] ?></strong> ?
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
                                    <td colspan="6" class="text-center text-muted">
                                        Data project belum tersedia
                                    </td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambahProject" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="<?= base_url('admin/project/store') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Project</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label>Judul Project</label>
                                <input type="text" name="judul_project" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Tanggal</label>
                                <input type="date" name="tanggal" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Status</label>
                                <select name="status" class="form-select">
                                    <option value="publish">Publish</option>
                                    <option value="draft">Draft</option>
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