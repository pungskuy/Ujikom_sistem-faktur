<aside class="sidebar no-print">
    <div class="menu-title">Menu Utama</div>
    <a href="<?= BASE_URL ?>/index.php" class="menu-item <?= ($activeMenu ?? '') === 'beranda' ? 'active' : '' ?>">
        <i class="bi bi-house"></i> Beranda
    </a>

    <div class="menu-title mt-3">Kelola Data</div>
    <div class="submenu">
        <a href="<?= BASE_URL ?>/pages/perusahaan/index.php" class="menu-item <?= ($activeSub ?? '') === 'list_perusahaan' ? 'active' : '' ?>">
            Daftar Perusahaan
        </a>
        <a href="<?= BASE_URL ?>/pages/perusahaan/tambah.php" class="menu-item <?= ($activeSub ?? '') === 'tambah_perusahaan' ? 'active' : '' ?>">
            Tambah Perusahaan
        </a>
        <a href="<?= BASE_URL ?>/pages/customer/index.php" class="menu-item <?= ($activeSub ?? '') === 'list_customer' ? 'active' : '' ?>">
            Daftar Customer
        </a>
        <a href="<?= BASE_URL ?>/pages/customer/tambah.php" class="menu-item <?= ($activeSub ?? '') === 'tambah_customer' ? 'active' : '' ?>">
            Tambah Customer
        </a>
        <a href="<?= BASE_URL ?>/pages/produk/index.php" class="menu-item <?= ($activeSub ?? '') === 'list_produk' ? 'active' : '' ?>">
            Daftar Produk
        </a>
        <a href="<?= BASE_URL ?>/pages/produk/tambah.php" class="menu-item <?= ($activeSub ?? '') === 'tambah_produk' ? 'active' : '' ?>">
            Tambah Produk
        </a>
    </div>

    <div class="menu-title mt-3">Transaksi</div>
    <div class="submenu">
        <a href="<?= BASE_URL ?>/pages/penjualan/index.php" class="menu-item <?= ($activeSub ?? '') === 'list_penjualan' ? 'active' : '' ?>">
            Daftar Penjualan
        </a>
        <a href="<?= BASE_URL ?>/pages/penjualan/tambah.php" class="menu-item <?= ($activeSub ?? '') === 'tambah_penjualan' ? 'active' : '' ?>">
            Tambah Penjualan
        </a>
    </div>
</aside>

<main class="content-area">
