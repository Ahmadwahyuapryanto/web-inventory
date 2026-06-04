<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="main-content">
    <?= $this->include('layouts/topbar') ?>
    <div class="page-content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center no-print">
                <span><i class="fas fa-file-alt"></i> <?= $title ?></span>
                <a href="<?= base_url('laporan') ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <form method="get" class="mb-3 row g-2 no-print">
                    <div class="col-md-3">
                        <label class="form-label small">Dari Tanggal</label>
                        <input type="date" name="start" class="form-control" value="<?= $start ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Sampai Tanggal</label>
                        <input type="date" name="end" class="form-control" value="<?= $end ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">&nbsp;</label>
                        <div>
                            <button class="btn btn-primary" type="submit"><i class="fas fa-filter"></i> Filter</button>
                            <button type="button" class="btn btn-danger" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
                            <a href="<?= base_url('laporan/export-excel/retur') ?>?start=<?= $start ?>&end=<?= $end ?>" class="btn btn-success"><i class="fas fa-file-excel"></i> Excel</a>
                        </div>
                    </div>
                </form>

                <div class="text-center mb-4">
                    <h3>UD JAYA LESTARI</h3>
                    <h5>Laporan Retur Barang</h5>
                    <p class="text-muted">Periode: <?= tgl_indo($start) ?> s/d <?= tgl_indo($end) ?></p>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>No Retur</th>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Jenis</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($retur)): ?>
                                <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                            <?php else: $no = 1; foreach ($retur as $r): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $r['no_retur'] ?></td>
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
    .sidebar, .topbar, .no-print, .btn, form { display: none !important; }
    .main-content { margin-left: 0 !important; }
    .card { border: none !important; box-shadow: none !important; }
    .card-header { background: #fff !important; }
}
</style>
<?= $this->endSection() ?>
