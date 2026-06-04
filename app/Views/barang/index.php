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
                <span><i class="fas fa-box"></i> Data Barang</span>
                <div>
                    <a href="<?= base_url('barang/create') ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Barang
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="get" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="keyword" class="form-control" placeholder="Cari kode / nama barang / jenis..." value="<?= $keyword ?? '' ?>">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                        <?php if ($keyword): ?>
                            <a href="<?= base_url('barang') ?>" class="btn btn-secondary"><i class="fas fa-times"></i> Reset</a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="50">No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th>Satuan</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Min</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($barang)): ?>
                                <tr><td colspan="10" class="text-center">Tidak ada data</td></tr>
                            <?php else: $no = 1; foreach ($barang as $b): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= $b['kode_barang'] ?></strong></td>
                                    <td><?= $b['nama_barang'] ?></td>
                                    <td><?= $b['nama_kategori'] ?? '-' ?></td>
                                    <td><?= $b['jenis_barang'] ?? '-' ?></td>
                                    <td><?= $b['satuan'] ?></td>
                                    <td><?= rupiah($b['harga']) ?></td>
                                    <td>
                                        <?php if ($b['stok'] <= $b['stok_minimum']): ?>
                                            <span class="badge bg-danger"><?= $b['stok'] ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-success"><?= $b['stok'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $b['stok_minimum'] ?></td>
                                    <td class="table-actions">
                                        <a href="<?= base_url('barang/detail/' . $b['id_barang']) ?>" class="btn btn-info btn-sm" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('barang/edit/' . $b['id_barang']) ?>" class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('barang/delete/' . $b['id_barang']) ?>')" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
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
