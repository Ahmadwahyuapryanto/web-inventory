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
                <span><i class="fas fa-undo"></i> Data Retur Barang</span>
                <a href="<?= base_url('retur/create') ?>" class="btn btn-danger btn-sm">
                    <i class="fas fa-plus"></i> Input Retur
                </a>
            </div>
            <div class="card-body">
                <form method="get" class="mb-3 row g-2">
                    <div class="col-md-4">
                        <label class="form-label small">Dari Tanggal</label>
                        <input type="date" name="tanggal_awal" class="form-control" value="<?= $tanggal_awal ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Sampai Tanggal</label>
                        <input type="date" name="tanggal_akhir" class="form-control" value="<?= $tanggal_akhir ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">&nbsp;</label>
                        <div>
                            <button class="btn btn-primary" type="submit"><i class="fas fa-filter"></i> Filter</button>
                            <a href="<?= base_url('retur') ?>" class="btn btn-secondary"><i class="fas fa-sync"></i></a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>No Retur</th>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Jenis</th>
                                <th>Keterangan</th>
                                <th>User</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($retur)): ?>
                                <tr><td colspan="9" class="text-center">Tidak ada data</td></tr>
                            <?php else: $no = 1; foreach ($retur as $r): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= $r['no_retur'] ?></strong></td>
                                    <td><?= tgl_indo_short($r['tanggal_retur']) ?></td>
                                    <td><?= $r['nama_barang'] ?></td>
                                    <td><?= $r['jumlah_retur'] ?> <?= $r['satuan'] ?></td>
                                    <td>
                                        <?php if ($r['jenis_retur'] == 'masuk'): ?>
                                            <span class="badge bg-success">Retur Masuk</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Retur Keluar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $r['keterangan'] ?? '-' ?></td>
                                    <td><?= $r['nama_user'] ?? '-' ?></td>
                                    <td>
                                        <a href="<?= base_url('retur/cetak/' . $r['id_retur']) ?>" target="_blank" class="btn btn-info btn-sm">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <?php if (session('role') == 'admin'): ?>
                                        <a href="<?= base_url('retur/edit/' . $r['id_retur']) ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('retur/delete/' . $r['id_retur']) ?>')" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        <?php endif; ?>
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
