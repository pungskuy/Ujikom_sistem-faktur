<?php
$pageTitle = 'Beranda';
$activeMenu = 'beranda';
$activeSub = '';

require_once __DIR__ . '/classes/Perusahaan.php';
require_once __DIR__ . '/classes/Customer.php';
require_once __DIR__ . '/classes/Produk.php';
require_once __DIR__ . '/classes/Faktur.php';

$perusahaan = new Perusahaan();
$customer = new Customer();
$produk = new Produk();
$faktur = new Faktur();

$totalPerusahaan = count($perusahaan->getAll());
$totalCustomer = count($customer->getAll());
$totalProduk = count($produk->getAll());
$totalFaktur = count($faktur->getAll());

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<h2 class="page-title"><i class="bi bi-house"></i> Beranda</h2>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card stat-blue">
            <h3><?= $totalPerusahaan ?></h3>
            <p>Perusahaan</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-green">
            <h3><?= $totalCustomer ?></h3>
            <p>Customer</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-orange">
            <h3><?= $totalProduk ?></h3>
            <p>Produk</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-purple">
            <h3><?= $totalFaktur ?></h3>
            <p>Faktur</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header p-3">
        <i class="bi bi-info-circle"></i> Selamat Datang
    </div>
    <div class="card-body">
        <p>Sistem Faktur Penjualan berbasis web untuk mengelola data perusahaan, customer, produk, dan transaksi penjualan.</p>
        <hr>
        <h6>Menu yang tersedia:</h6>
        <ul>
            <li><strong>Kelola Data Perusahaan</strong> - Tambah, ubah, hapus data perusahaan</li>
            <li><strong>Kelola Data Customer</strong> - Tambah, ubah, hapus, preview/cetak data customer</li>
            <li><strong>Kelola Data Produk</strong> - Tambah, ubah, hapus data produk</li>
            <li><strong>Kelola Data Penjualan</strong> - Tambah transaksi penjualan dan cetak faktur</li>
        </ul>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
