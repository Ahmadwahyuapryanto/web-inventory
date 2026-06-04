<div class="sidebar">
    <div class="brand">
        <h4><i class="fas fa-boxes"></i> UD Jaya Lestari</h4>
        <small>Sistem Inventory</small>
    </div>
    <ul class="menu">
        <li>
            <a href="<?= base_url('dashboard') ?>" class="<?= (uri_string() == 'dashboard') ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>

        <li class="menu-header">Master Data</li>
        <?php if (session('role') == 'admin'): ?>
        <li>
            <a href="<?= base_url('barang') ?>" class="<?= strpos(uri_string(), 'barang') === 0 ? 'active' : '' ?>">
                <i class="fas fa-box"></i> Data Barang
            </a>
        </li>
        <li>
            <a href="<?= base_url('kategori') ?>" class="<?= uri_string() == 'kategori' ? 'active' : '' ?>">
                <i class="fas fa-tags"></i> Kategori
            </a>
        </li>
        <li>
            <a href="<?= base_url('supplier') ?>" class="<?= uri_string() == 'supplier' ? 'active' : '' ?>">
                <i class="fas fa-truck"></i> Supplier
            </a>
        </li>
        <?php endif; ?>

        <li class="menu-header">Transaksi</li>
        <li>
            <a href="<?= base_url('barang-masuk') ?>" class="<?= strpos(uri_string(), 'barang-masuk') === 0 ? 'active' : '' ?>">
                <i class="fas fa-arrow-down"></i> Barang Masuk
            </a>
        </li>
        <li>
            <a href="<?= base_url('barang-keluar') ?>" class="<?= strpos(uri_string(), 'barang-keluar') === 0 ? 'active' : '' ?>">
                <i class="fas fa-arrow-up"></i> Barang Keluar
            </a>
        </li>
        <li>
            <a href="<?= base_url('retur') ?>" class="<?= strpos(uri_string(), 'retur') === 0 ? 'active' : '' ?>">
                <i class="fas fa-undo"></i> Retur Barang
            </a>
        </li>

        <li class="menu-header">Manajemen Stok</li>
        <li>
            <a href="<?= base_url('stok') ?>" class="<?= uri_string() == 'stok' ? 'active' : '' ?>">
                <i class="fas fa-cubes"></i> Monitoring Stok
            </a>
        </li>
        <li>
            <a href="<?= base_url('stok/opname') ?>" class="<?= uri_string() == 'stok/opname' ? 'active' : '' ?>">
                <i class="fas fa-clipboard-check"></i> Stock Opname
            </a>
        </li>

        <li class="menu-header">Laporan</li>
        <li>
            <a href="<?= base_url('laporan') ?>" class="<?= uri_string() == 'laporan' ? 'active' : '' ?>">
                <i class="fas fa-file-alt"></i> Semua Laporan
            </a>
        </li>

        <?php if (session('role') == 'admin'): ?>
        <li class="menu-header">Pengaturan</li>
        <li>
            <a href="<?= base_url('users') ?>" class="<?= strpos(uri_string(), 'users') === 0 ? 'active' : '' ?>">
                <i class="fas fa-users-cog"></i> Manajemen User
            </a>
        </li>
        <?php endif; ?>

        <li>
            <a href="<?= base_url('ganti-password') ?>" class="<?= uri_string() == 'ganti-password' ? 'active' : '' ?>">
                <i class="fas fa-key"></i> Ganti Password
            </a>
        </li>

        <li style="margin-top:30px;">
            <a href="<?= base_url('logout') ?>" style="color:#e74a3b;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>
