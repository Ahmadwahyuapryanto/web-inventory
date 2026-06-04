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

        <!-- Welcome -->
        <div class="alert alert-primary mb-4">
            <h5 class="mb-0"><i class="fas fa-hand-wave"></i> Selamat Datang, <strong><?= session('nama_user') ?></strong>!</h5>
            <small>Anda login sebagai <strong><?= session('role') == 'admin' ? 'Administrator' : 'Admin Gudang' ?></strong>. Berikut ringkasan data sistem inventory.</small>
        </div>

        <!-- Stat Cards -->
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-primary">
                    <small>Total Data Barang</small>
                    <h2><?= $total_barang ?></h2>
                    <i class="fas fa-box"></i>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-success">
                    <small>Total Barang Masuk</small>
                    <h2><?= $total_masuk ?></h2>
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-warning">
                    <small>Total Barang Keluar</small>
                    <h2><?= $total_keluar ?></h2>
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-danger">
                    <small>Total Retur</small>
                    <h2><?= $total_retur ?></h2>
                    <i class="fas fa-undo"></i>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-info">
                    <small>Total Supplier</small>
                    <h2><?= $total_supplier ?></h2>
                    <i class="fas fa-truck"></i>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-secondary">
                    <small>Total Stok</small>
                    <h2><?= number_format($total_stok) ?></h2>
                    <i class="fas fa-cubes"></i>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-success">
                    <small>Nilai Barang Masuk</small>
                    <h2 style="font-size: 22px;"><?= 'Rp ' . number_format($total_nilai_masuk, 0, ',', '.') ?></h2>
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card bg-gradient-warning">
                    <small>Stok Menipis</small>
                    <h2><?= count($stok_minimum) ?></h2>
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mt-3">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-chart-line"></i> Grafik Transaksi Barang Tahun <?= date('Y') ?>
                    </div>
                    <div class="card-body">
                        <canvas id="chartTransaksi" height="100"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-exclamation-triangle text-danger"></i> Notifikasi Stok Menipis
                    </div>
                    <div class="card-body" style="max-height: 350px; overflow-y: auto;">
                        <?php if (empty($stok_minimum)): ?>
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 40px;"></i>
                                <p class="mt-2">Semua stok aman</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($stok_minimum as $s): ?>
                                <div class="alert alert-warning py-2 mb-2">
                                    <strong><?= $s['nama_barang'] ?></strong><br>
                                    <small>Stok: <span class="badge bg-danger"><?= $s['stok'] ?></span> | Minimum: <?= $s['stok_minimum'] ?></small>
                                </div>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Stok Barang & Transaksi Terbaru -->
        <div class="row mt-3">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-cubes"></i> Informasi Stok Barang
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stok_barang as $b): ?>
                                    <tr>
                                        <td><small><?= $b['kode_barang'] ?></small></td>
                                        <td><?= $b['nama_barang'] ?></td>
                                        <td><strong><?= $b['stok'] ?></strong> <?= $b['satuan'] ?></td>
                                        <td>
                                            <?php if ($b['stok'] <= $b['stok_minimum']): ?>
                                                <span class="badge bg-danger">Menipis</span>
                                            <?php elseif ($b['stok'] <= $b['stok_minimum'] * 2): ?>
                                                <span class="badge bg-warning">Perhatian</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Aman</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-history"></i> Transaksi Terbaru
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <?php if (empty($transaksi_terbaru)): ?>
                            <div class="text-center text-muted py-3">Belum ada transaksi</div>
                        <?php else: ?>
                            <?php foreach ($transaksi_terbaru as $t): ?>
                                <div class="d-flex align-items-center border-bottom py-2">
                                    <div class="me-3">
                                        <span class="badge bg-<?= $t['jenis'] == 'masuk' ? 'success' : 'warning' ?> p-2">
                                            <i class="fas fa-arrow-<?= $t['jenis'] == 'masuk' ? 'down' : 'up' ?>"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <strong><?= $t['nama_barang'] ?? '-' ?></strong><br>
                                        <small class="text-muted"><?= $t['no_transaksi'] ?? '-' ?> | <?= isset($t['tanggal_masuk']) ? tgl_indo_short($t['tanggal_masuk']) : '-' ?></small>
                                    </div>
                                    <div>
                                        <span class="badge bg-secondary"><?= $t['jumlah'] ?? 0 ?></span>
                                    </div>
                                </div>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layouts/footer') ?>

<?= $this->section('scripts') ?>
<script>
const ctx = document.getElementById('chartTransaksi').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [
            {
                label: 'Barang Masuk',
                data: [<?= $chart_masuk ?>],
                backgroundColor: 'rgba(28, 200, 138, 0.8)',
                borderColor: 'rgba(28, 200, 138, 1)',
                borderWidth: 1
            },
            {
                label: 'Barang Keluar',
                data: [<?= $chart_keluar ?>],
                backgroundColor: 'rgba(246, 194, 62, 0.8)',
                borderColor: 'rgba(246, 194, 62, 1)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
<?= $this->endSection() ?>
