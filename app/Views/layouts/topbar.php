<div class="topbar">
    <div>
        <h5 class="mb-0"><?= $title ?? 'Dashboard' ?></h5>
    </div>
    <div class="d-flex align-items-center">
        <span class="me-3">
            <i class="fas fa-user-circle"></i>
            <strong><?= session('nama_user') ?></strong>
            <span class="badge bg-<?= session('role') == 'admin' ? 'primary' : 'success' ?> badge-role">
                <?= session('role') == 'admin' ? 'Administrator' : 'Admin Gudang' ?>
            </span>
        </span>
    </div>
</div>
