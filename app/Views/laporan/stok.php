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
                    <a href="<?= base_url('laporan/export-excel/stok') ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <h3>UD JAYA LESTARI</h3>
                    <h5>Laporan Stok Barang</h5>
                    <p class="text-muted">Dicetak pada: <?= tgl_indo(date('Y-m-d')) ?></p>
                </div>

                <?php $total_nilai = 0; foreach ($barang as $b) { $total_nilai += $b['stok'] * $b['harga']; } ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th>Stok</th>
                                <th>Min</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($barang)): ?>
                                <tr><td colspan="9" class="text-center">Tidak ada data</td></tr>
                            <?php else: $no = 1; foreach ($barang as $b): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $b['kode_barang'] ?></td>
                                    <td><?= $b['nama_barang'] ?></td>
                                    <td><?= $b['nama_kategori'] ?? '-' ?></td>
                                    <td><?= $b['satuan'] ?></td>
                                    <td><?= $b['stok'] ?></td>
                                    <td><?= $b['stok_minimum'] ?></td>
                                    <td><?= rupiah($b['harga']) ?></td>
                                    <td><?= rupiah($b['stok'] * $b['harga']) ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary">
                                <th colspan="8" class="text-end">Total Nilai Stok:</th>
                                <th><?= rupiah($total_nilai) ?></th>
                            </tr>
                        </tfoot>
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
