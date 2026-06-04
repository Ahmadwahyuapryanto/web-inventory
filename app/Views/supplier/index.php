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

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-truck"></i> Data Supplier</span>
                <a href="<?= base_url('supplier/create') ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Supplier
                </a>
            </div>
            <div class="card-body">
                <form method="get" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="keyword" class="form-control" placeholder="Cari supplier..." value="<?= $keyword ?? '' ?>">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                        <?php if ($keyword): ?>
                            <a href="<?= base_url('supplier') ?>" class="btn btn-secondary"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Supplier</th>
                                <th>Alamat</th>
                                <th>No Telp</th>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($supplier)): ?>
                                <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                            <?php else: $no = 1; foreach ($supplier as $s): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= $s['kode_supplier'] ?></strong></td>
                                    <td><?= $s['nama_supplier'] ?></td>
                                    <td><?= $s['alamat'] ?? '-' ?></td>
                                    <td><?= $s['no_telp'] ?? '-' ?></td>
                                    <td><?= $s['email'] ?? '-' ?></td>
                                    <td>
                                        <a href="<?= base_url('supplier/edit/' . $s['id_supplier']) ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('supplier/delete/' . $s['id_supplier']) ?>')" class="btn btn-danger btn-sm">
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

<?= $this->include('layouts/footer') ?>
