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
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismiss-auto alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-arrow-up"></i> Riwayat Barang Keluar</span>
                <a href="<?= base_url('barang-keluar/create') ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-plus"></i> Input Barang Keluar
                </a>
            </div>
            <div class="card-body">
                <form method="get" class="mb-3 row g-2">
                    <div class="col-md-3">
                        <label class="form-label small">Dari Tanggal</label>
                        <input type="date" name="tanggal_awal" class="form-control" value="<?= $tanggal_awal ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Sampai Tanggal</label>
                        <input type="date" name="tanggal_akhir" class="form-control" value="<?= $tanggal_akhir ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Cari</label>
                        <input type="text" name="keyword" class="form-control" value="<?= $keyword ?? '' ?>" placeholder="Nama barang / no transaksi">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">&nbsp;</label>
                        <div>
                            <button class="btn btn-primary" type="submit"><i class="fas fa-filter"></i> Filter</button>
                            <a href="<?= base_url('barang-keluar') ?>" class="btn btn-secondary"><i class="fas fa-sync"></i></a>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>No Transaksi</th>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Tujuan</th>
                                <th>Penerima</th>
                                <th>User</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($barang_keluar)): ?>
                                <tr><td colspan="9" class="text-center">Tidak ada data</td></tr>
                            <?php else: $no = 1; foreach ($barang_keluar as $bk): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= $bk['no_transaksi'] ?></strong></td>
                                    <td><?= tgl_indo_short($bk['tanggal_keluar']) ?></td>
                                    <td><?= $bk['nama_barang'] ?></td>
                                    <td><?= $bk['jumlah'] ?> <?= $bk['satuan'] ?></td>
                                    <td><?= $bk['tujuan'] ?? '-' ?></td>
                                    <td><?= $bk['penerima'] ?? '-' ?></td>
                                    <td><?= $bk['nama_user'] ?? '-' ?></td>
                                    <td>
                                        <a href="<?= base_url('barang-keluar/cetak/' . $bk['id_keluar']) ?>" target="_blank" class="btn btn-info btn-sm">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <?php if (session('role') == 'admin'): ?>
                                        <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('barang-keluar/delete/' . $bk['id_keluar']) ?>')" class="btn btn-danger btn-sm">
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
