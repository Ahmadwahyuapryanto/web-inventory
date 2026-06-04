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
                        </div>
                    </div>
                </form>

                <div class="text-center mb-4">
                    <h3>UD JAYA LESTARI</h3>
                    <h5>Laporan Transaksi Per Periode</h5>
                    <p class="text-muted">Periode: <?= tgl_indo($start) ?> s/d <?= tgl_indo($end) ?></p>
                </div>

                <?php
                $total_masuk = 0;
                $total_keluar = 0;
                $total_nilai_masuk = 0;
                foreach ($masuk as $m) { $total_masuk += $m['jumlah']; $total_nilai_masuk += $m['total_harga']; }
                foreach ($keluar as $k) { $total_keluar += $k['jumlah']; }
                ?>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="alert alert-success text-center">
                            <strong>Total Barang Masuk:</strong><br>
                            <h3><?= number_format($total_masuk) ?> unit</h3>
                            <p>Nilai: <?= rupiah($total_nilai_masuk) ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-warning text-center">
                            <strong>Total Barang Keluar:</strong><br>
                            <h3><?= number_format($total_keluar) ?> unit</h3>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4">Barang Masuk</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>No Transaksi</th>
                                <th>Supplier</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($masuk)): ?>
                                <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                            <?php else: $no = 1; foreach ($masuk as $m): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= tgl_indo_short($m['tanggal_masuk']) ?></td>
                                    <td><?= $m['no_transaksi'] ?></td>
                                    <td><?= $m['nama_supplier'] ?? '-' ?></td>
                                    <td><?= $m['nama_barang'] ?></td>
                                    <td><?= $m['jumlah'] ?></td>
                                    <td><?= rupiah($m['total_harga']) ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>

                <h5 class="mt-4">Barang Keluar</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>No Transaksi</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Tujuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($keluar)): ?>
                                <tr><td colspan="6" class="text-center">Tidak ada data</td></tr>
                            <?php else: $no = 1; foreach ($keluar as $k): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= tgl_indo_short($k['tanggal_keluar']) ?></td>
                                    <td><?= $k['no_transaksi'] ?></td>
                                    <td><?= $k['nama_barang'] ?></td>
                                    <td><?= $k['jumlah'] ?></td>
                                    <td><?= $k['tujuan'] ?? '-' ?></td>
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
