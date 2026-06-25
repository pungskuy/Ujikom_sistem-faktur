<?php
$pageTitle = 'Cetak Data Customer';
$activeMenu = 'customer';

require_once __DIR__ . '/../../classes/Customer.php';
$model = new Customer();
$id = $_GET['id'] ?? 0;
$data = $model->getById($id);

if (!$data) {
    die('Data tidak ditemukan');
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="invoice-box">
    <div class="invoice-header">
        <h2>DATA CUSTOMER</h2>
        <p>APOTEK Demo - Sistem Faktur Penjualan</p>
    </div>

    <table>
        <tr>
            <td width="150"><strong>ID Customer</strong></td>
            <td>: <?= $data['id_customer'] ?></td>
        </tr>
        <tr>
            <td><strong>Nama Customer</strong></td>
            <td>: <?= htmlspecialchars($data['nama_customer']) ?></td>
        </tr>
        <tr>
            <td><strong>Perusahaan</strong></td>
            <td>: <?= htmlspecialchars($data['perusahaan_cust']) ?></td>
        </tr>
        <tr>
            <td><strong>No. Telepon</strong></td>
            <td>: <?= htmlspecialchars($data['no_telp'] ?? '-') ?></td>
        </tr>
        <tr>
            <td><strong>Alamat</strong></td>
            <td>: <?= htmlspecialchars($data['alamat']) ?></td>
        </tr>
    </table>

    <div class="mt-4 no-print text-center">
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
