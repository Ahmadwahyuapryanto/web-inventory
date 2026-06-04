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

        <div class="row mb-3">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-primary">
                    <small>Total Nilai Stok</small>
                    <h2 style="font-size: 22px;"><?= rupiah($total_nilai_stok) ?></h2>
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-success">
                    <small>Barang Masuk Bulan Ini</small>
                    <h2><?= number_format($masuk_bulan_ini) ?></h2>
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-warning">
                    <small>Barang Keluar Bulan Ini</small>
                    <h2><?= number_format($keluar_bulan_ini) ?></h2>
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-danger">
                    <small>Stok Menipis</small>
                    <h2><?= count($stok_minimum) ?></h2>
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-cubes"></i> Monitoring Stok Real-Time</span>
                <?php if (session('role') == 'admin'): ?>
                <a href="<?= base_url('stok/opname') ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-clipboard-check"></i> Stock Opname
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok Sistem</th>
                                <th>Stok Minimum</th>
                                <th>Selisih</th>
                                <th>Status</th>
                                <th>Nilai Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($barang)): ?>
                                <tr><td colspan="8" class="text-center">Tidak ada data</td></tr>
                            <?php else: foreach ($barang as $b): ?>
                                <tr>
                                    <td><strong><?= $b['kode_barang'] ?></strong></td>
                                    <td><?= $b['nama_barang'] ?></td>
                                    <td><?= $b['nama_kategori'] ?? '-' ?></td>
                                    <td><strong><?= $b['stok'] ?></strong> <?= $b['satuan'] ?></td>
                                    <td><?= $b['stok_minimum'] ?> <?= $b['satuan'] ?></td>
                                    <td>
                                        <?php $selisih = $b['stok'] - $b['stok_minimum']; ?>
                                        <span class="badge bg-<?= $selisih > 0 ? 'success' : 'danger' ?>">
                                            <?= $selisih > 0 ? '+' : '' ?><?= $selisih ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($b['stok'] <= 0): ?>
                                            <span class="badge bg-dark">Habis</span>
                                        <?php elseif ($b['stok'] <= $b['stok_minimum']): ?>
                                            <span class="badge bg-danger">Menipis</span>
                                        <?php elseif ($b['stok'] <= $b['stok_minimum'] * 2): ?>
                                            <span class="badge bg-warning">Perhatian</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Aman</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= rupiah($b['stok'] * $b['harga']) ?></td>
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
