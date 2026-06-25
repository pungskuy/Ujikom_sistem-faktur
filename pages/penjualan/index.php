<?php
$pageTitle = 'Daftar Penjualan';
$activeMenu = 'penjualan';
$activeSub = 'list_penjualan';

require_once __DIR__ . '/../../classes/Faktur.php';
$model = new Faktur();
$data = $model->getAll();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<h2 class="page-title"><i class="bi bi-cart"></i> Daftar Penjualan</h2>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= htmlspecialchars($_GET['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center p-3">
        <span>Data Faktur Penjualan</span>
        <a href="tambah.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah Penjualan</a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>No Faktur</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Perusahaan</th>
                    <th>Metode Bayar</th>
                    <th>Grand Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data)): ?>
                <tr><td colspan="7" class="text-center">Belum ada data</td></tr>
                <?php else: ?>
                <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['no_faktur']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tgl_faktur'])) ?></td>
                    <td><?= htmlspecialchars($row['nama_customer']) ?></td>
                    <td><?= htmlspecialchars($row['nama_perusahaan']) ?></td>
                    <td><?= htmlspecialchars($row['metode_bayar']) ?></td>
                    <td>Rp <?= number_format($row['grand_total'], 0, ',', '.') ?></td>
                    <td>
                        <a href="cetak.php?no=<?= urlencode($row['no_faktur']) ?>" class="btn btn-info btn-sm" target="_blank"><i class="bi bi-printer"></i></a>
                        <a href="hapus.php?no=<?= urlencode($row['no_faktur']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus faktur ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
