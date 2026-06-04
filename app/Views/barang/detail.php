<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="main-content">
    <?= $this->include('layouts/topbar') ?>
    <div class="page-content">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-eye"></i> Detail Barang
                <a href="<?= base_url('barang') ?>" class="btn btn-secondary btn-sm float-end">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="200">Kode Barang</th>
                        <td><strong><?= $barang['kode_barang'] ?></strong></td>
                    </tr>
                    <tr>
                        <th>Nama Barang</th>
                        <td><?= $barang['nama_barang'] ?></td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td><?= $barang['nama_kategori'] ?? '-' ?></td>
                    </tr>
                    <tr>
                        <th>Jenis Barang</th>
                        <td><?= $barang['jenis_barang'] ?? '-' ?></td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td><?= rupiah($barang['harga']) ?></td>
                    </tr>
                    <tr>
                        <th>Satuan</th>
                        <td><?= $barang['satuan'] ?></td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>
                            <?php if ($barang['stok'] <= $barang['stok_minimum']): ?>
                                <span class="badge bg-danger"><?= $barang['stok'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-success"><?= $barang['stok'] ?></span>
                            <?php endif; ?>
                            <?= $barang['satuan'] ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Stok Minimum</th>
                        <td><?= $barang['stok_minimum'] ?> <?= $barang['satuan'] ?></td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td><?= $barang['deskripsi'] ?? '-' ?></td>
                    </tr>
                </table>

                <a href="<?= base_url('barang/edit/' . $barang['id_barang']) ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="<?= base_url('barang') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layouts/footer') ?>
