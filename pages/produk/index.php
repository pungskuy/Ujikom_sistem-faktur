<?php
$pageTitle = 'Daftar Produk';
$activeMenu = 'produk';
$activeSub = 'list_produk';

require_once __DIR__ . '/../../classes/Produk.php';
$model = new Produk();
$data = $model->getAll();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<h2 class="page-title"><i class="bi bi-box"></i> Daftar Produk</h2>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= htmlspecialchars($_GET['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center p-3">
        <span>Data Produk</span>
        <a href="tambah.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah</a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Satuan</th>
                    <th>Batch & ED</th>
                    <th>Jenis</th>
                    <th>Stock</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data)): ?>
                <tr><td colspan="8" class="text-center">Belum ada data</td></tr>
                <?php else: ?>
                <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= $row['id_produk'] ?></td>
                    <td><strong><?= htmlspecialchars($row['nama_produk']) ?></strong></td>
                    <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($row['satuan'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['batch_ed'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['jenis']) ?></td>
                    <td><?= $row['stock'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id_produk'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <a href="hapus.php?id=<?= $row['id_produk'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
