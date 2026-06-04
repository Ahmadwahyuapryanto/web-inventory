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
                <span><i class="fas fa-arrow-down"></i> Riwayat Barang Masuk</span>
                <a href="<?= base_url('barang-masuk/create') ?>" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Input Barang Masuk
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
                            <a href="<?= base_url('barang-masuk') ?>" class="btn btn-secondary"><i class="fas fa-sync"></i> Reset</a>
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
                                <th>Supplier</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Total</th>
                                <th>User</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($barang_masuk)): ?>
                                <tr><td colspan="10" class="text-center">Tidak ada data</td></tr>
                            <?php else: $no = 1; foreach ($barang_masuk as $bm): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= $bm['no_transaksi'] ?></strong></td>
                                    <td><?= tgl_indo_short($bm['tanggal_masuk']) ?></td>
                                    <td><?= $bm['nama_supplier'] ?? '-' ?></td>
                                    <td><?= $bm['nama_barang'] ?></td>
                                    <td><?= $bm['jumlah'] ?> <?= $bm['satuan'] ?></td>
                                    <td><?= rupiah($bm['harga']) ?></td>
                                    <td><?= rupiah($bm['total_harga']) ?></td>
                                    <td><?= $bm['nama_user'] ?? '-' ?></td>
                                    <td>
                                        <a href="<?= base_url('barang-masuk/cetak/' . $bm['id_masuk']) ?>" target="_blank" class="btn btn-info btn-sm">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <?php if (session('role') == 'admin'): ?>
                                        <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('barang-masuk/delete/' . $bm['id_masuk']) ?>')" class="btn btn-danger btn-sm">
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
