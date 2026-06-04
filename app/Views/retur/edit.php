<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="main-content">
    <?= $this->include('layouts/topbar') ?>
    <div class="page-content">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismiss-auto">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Retur
            </div>
            <div class="card-body">
                <form action="<?= base_url('retur/update/' . $retur['id_retur']) ?>" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No Retur</label>
                                <input type="text" class="form-control" value="<?= $retur['no_retur'] ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Retur <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_retur" class="form-control" value="<?= $retur['tanggal_retur'] ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                <select name="id_barang" class="form-select" required>
                                    <?php foreach ($barang as $b): ?>
                                        <option value="<?= $b['id_barang'] ?>" <?= $retur['id_barang'] == $b['id_barang'] ? 'selected' : '' ?>>
                                            <?= $b['kode_barang'] ?> - <?= $b['nama_barang'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Jumlah Retur <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah_retur" class="form-control" value="<?= $retur['jumlah_retur'] ?>" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Jenis Retur <span class="text-danger">*</span></label>
                                <select name="jenis_retur" class="form-select" required>
                                    <option value="masuk" <?= $retur['jenis_retur'] == 'masuk' ? 'selected' : '' ?>>Retur Masuk (Stok +)</option>
                                    <option value="keluar" <?= $retur['jenis_retur'] == 'keluar' ? 'selected' : '' ?>>Retur Keluar (Stok -)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan Retur</label>
                        <textarea name="keterangan" class="form-control" rows="3"><?= $retur['keterangan'] ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('retur') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layouts/footer') ?>
