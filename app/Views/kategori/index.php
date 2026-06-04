<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="main-content">
    <?= $this->include('layouts/topbar') ?>
    <div class="page-content">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismiss-auto alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header"><i class="fas fa-plus"></i> Tambah Kategori</div>
                    <div class="card-body">
                        <form action="<?= base_url('kategori/store') ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kategori" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header"><i class="fas fa-list"></i> Daftar Kategori</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama Kategori</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($kategori)): ?>
                                    <tr><td colspan="3" class="text-center">Belum ada data</td></tr>
                                <?php else: $no = 1; foreach ($kategori as $k): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td id="nama-<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" onclick="editKategori(<?= $k['id_kategori'] ?>, '<?= $k['nama_kategori'] ?>')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('kategori/delete/' . $k['id_kategori']) ?>')" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEdit" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="editNama" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->include('layouts/footer') ?>

<?= $this->section('scripts') ?>
<script>
function editKategori(id, nama) {
    document.getElementById('editNama').value = nama;
    document.getElementById('formEdit').action = '<?= base_url('kategori/update/') ?>' + id;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
<?= $this->endSection() ?>
