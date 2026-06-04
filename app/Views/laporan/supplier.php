<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="main-content">
    <?= $this->include('layouts/topbar') ?>
    <div class="page-content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center no-print">
                <span><i class="fas fa-file-alt"></i> <?= $title ?></span>
                <div>
                    <a href="<?= base_url('laporan') ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="button" class="btn btn-danger btn-sm" onclick="window.print()">
                        <i class="fas fa-print"></i> Cetak PDF
                    </button>
                    <a href="<?= base_url('laporan/export-excel/supplier') ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <h3>UD JAYA LESTARI</h3>
                    <h5>Laporan Data Supplier</h5>
                    <p class="text-muted">Dicetak pada: <?= tgl_indo(date('Y-m-d')) ?></p>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Supplier</th>
                                <th>Alamat</th>
                                <th>No Telp</th>
                                <th>Email</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($supplier)): ?>
                                <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                            <?php else: $no = 1; foreach ($supplier as $s): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $s['kode_supplier'] ?></td>
                                    <td><?= $s['nama_supplier'] ?></td>
                                    <td><?= $s['alamat'] ?? '-' ?></td>
                                    <td><?= $s['no_telp'] ?? '-' ?></td>
                                    <td><?= $s['email'] ?? '-' ?></td>
                                    <td><?= $s['keterangan'] ?? '-' ?></td>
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

<?= $this->section('styles') ?>
<style>
@media print {
    .sidebar, .topbar, .no-print, .btn { display: none !important; }
    .main-content { margin-left: 0 !important; }
    .card { border: none !important; box-shadow: none !important; }
    .card-header { background: #fff !important; }
}
</style>
<?= $this->endSection() ?>
