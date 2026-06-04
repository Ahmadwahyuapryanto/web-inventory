<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="main-content">
    <?= $this->include('layouts/topbar') ?>
    <div class="page-content">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-clipboard-check"></i> Stock Opname
                <a href="<?= base_url('stok') ?>" class="btn btn-secondary btn-sm float-end">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Masukkan jumlah stok fisik hasil penghitungan. Sistem akan otomatis mengupdate jika ada perbedaan dengan stok sistem.
                </div>

                <form action="<?= base_url('stok/opname/save') ?>" method="post">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Satuan</th>
                                    <th>Stok Sistem</th>
                                    <th>Stok Fisik</th>
                                    <th>Selisih</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($barang as $b): ?>
                                <tr>
                                    <td><?= $b['kode_barang'] ?></td>
                                    <td><?= $b['nama_barang'] ?></td>
                                    <td><?= $b['satuan'] ?></td>
                                    <td><strong><?= $b['stok'] ?></strong></td>
                                    <td>
                                        <input type="hidden" name="id_barang[]" value="<?= $b['id_barang'] ?>">
                                        <input type="number" name="stok_fisik[]" class="form-control form-control-sm" value="<?= $b['stok'] ?>" min="0" oninput="hitungSelisih(this, <?= $b['stok'] ?>, '<?= $b['id_barang'] ?>')">
                                    </td>
                                    <td><span id="selisih-<?= $b['id_barang'] ?>" class="badge bg-secondary">0</span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="<?= base_url('stok') ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning" onclick="return confirm('Simpan hasil stock opname? Stok sistem akan diupdate sesuai stok fisik.')">
                            <i class="fas fa-save"></i> Simpan Hasil Opname
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layouts/footer') ?>

<?= $this->section('scripts') ?>
<script>
function hitungSelisih(input, stokSistem, id) {
    const stokFisik = parseInt(input.value) || 0;
    const selisih = stokFisik - stokSistem;
    const badge = document.getElementById('selisih-' + id);
    badge.textContent = (selisih > 0 ? '+' : '') + selisih;
    badge.className = 'badge ' + (selisih === 0 ? 'bg-secondary' : (selisih > 0 ? 'bg-success' : 'bg-danger'));
}
</script>
<?= $this->endSection() ?>
