<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="main-content">
    <?= $this->include('layouts/topbar') ?>
    <div class="page-content">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Pilih jenis laporan yang ingin ditampilkan. Anda bisa memfilter berdasarkan tanggal, mencetak ke PDF, atau mengexport ke Excel.
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('laporan/barang') ?>" class="text-decoration-none">
                    <div class="card text-center h-100" style="cursor: pointer; transition: transform 0.2s;">
                        <div class="card-body">
                            <i class="fas fa-box fa-3x text-primary mb-3"></i>
                            <h5>Laporan Data Barang</h5>
                            <p class="text-muted small">Daftar semua barang dalam sistem</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('laporan/supplier') ?>" class="text-decoration-none">
                    <div class="card text-center h-100" style="cursor: pointer; transition: transform 0.2s;">
                        <div class="card-body">
                            <i class="fas fa-truck fa-3x text-success mb-3"></i>
                            <h5>Laporan Supplier</h5>
                            <p class="text-muted small">Daftar semua supplier</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('laporan/barang-masuk') ?>" class="text-decoration-none">
                    <div class="card text-center h-100" style="cursor: pointer; transition: transform 0.2s;">
                        <div class="card-body">
                            <i class="fas fa-arrow-down fa-3x text-info mb-3"></i>
                            <h5>Laporan Barang Masuk</h5>
                            <p class="text-muted small">Laporan transaksi barang masuk</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('laporan/barang-keluar') ?>" class="text-decoration-none">
                    <div class="card text-center h-100" style="cursor: pointer; transition: transform 0.2s;">
                        <div class="card-body">
                            <i class="fas fa-arrow-up fa-3x text-warning mb-3"></i>
                            <h5>Laporan Barang Keluar</h5>
                            <p class="text-muted small">Laporan transaksi barang keluar</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('laporan/retur') ?>" class="text-decoration-none">
                    <div class="card text-center h-100" style="cursor: pointer; transition: transform 0.2s;">
                        <div class="card-body">
                            <i class="fas fa-undo fa-3x text-danger mb-3"></i>
                            <h5>Laporan Retur</h5>
                            <p class="text-muted small">Laporan retur barang</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('laporan/stok') ?>" class="text-decoration-none">
                    <div class="card text-center h-100" style="cursor: pointer; transition: transform 0.2s;">
                        <div class="card-body">
                            <i class="fas fa-cubes fa-3x text-secondary mb-3"></i>
                            <h5>Laporan Stok</h5>
                            <p class="text-muted small">Posisi stok barang saat ini</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-12 mb-3">
                <a href="<?= base_url('laporan/transaksi-periode') ?>" class="text-decoration-none">
                    <div class="card text-center" style="cursor: pointer;">
                        <div class="card-body">
                            <i class="fas fa-calendar-alt fa-3x text-dark mb-3"></i>
                            <h5>Laporan Transaksi Per Periode</h5>
                            <p class="text-muted small">Laporan gabungan barang masuk dan keluar berdasarkan periode tertentu</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layouts/footer') ?>
