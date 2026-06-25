<?php
require_once __DIR__ . '/../config/database.php';

if (!isset($pageTitle)) {
    $pageTitle = 'Sistem Faktur Penjualan';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Sistem Faktur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<header class="site-header">
    <h1><i class="bi bi-receipt"></i> SISTEM FAKTUR PENJUALAN</h1>
    <p>APOTEK Demo - Sertifikasi Kompetensi Pemrogram</p>
</header>

<nav class="site-nav navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link <?= ($activeMenu ?? '') === 'beranda' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">
                        <i class="bi bi-house"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activeMenu ?? '') === 'perusahaan' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/perusahaan/index.php">
                        <i class="bi bi-building"></i> Kelola Perusahaan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activeMenu ?? '') === 'customer' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/customer/index.php">
                        <i class="bi bi-people"></i> Kelola Customer
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activeMenu ?? '') === 'produk' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/produk/index.php">
                        <i class="bi bi-box"></i> Kelola Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activeMenu ?? '') === 'penjualan' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/penjualan/index.php">
                        <i class="bi bi-cart"></i> Kelola Penjualan
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="main-wrapper">
