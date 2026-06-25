<?php
$pageTitle = 'Daftar Customer';
$activeMenu = 'customer';
$activeSub = 'list_customer';

require_once __DIR__ . '/../../classes/Customer.php';
$model = new Customer();
$data = $model->getAll();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<h2 class="page-title"><i class="bi bi-people"></i> Daftar Customer</h2>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= htmlspecialchars($_GET['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center p-3">
        <span>Data Customer</span>
        <a href="tambah.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah</a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Customer</th>
                    <th>Perusahaan</th>
                    <th>No. Telp</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data)): ?>
                <tr><td colspan="6" class="text-center">Belum ada data</td></tr>
                <?php else: ?>
                <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= $row['id_customer'] ?></td>
                    <td><strong><?= htmlspecialchars($row['nama_customer']) ?></strong></td>
                    <td><?= htmlspecialchars($row['perusahaan_cust']) ?></td>
                    <td><?= htmlspecialchars($row['no_telp'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td>
                        <a href="cetak.php?id=<?= $row['id_customer'] ?>" class="btn btn-info btn-sm" target="_blank"><i class="bi bi-printer"></i></a>
                        <a href="edit.php?id=<?= $row['id_customer'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <a href="hapus.php?id=<?= $row['id_customer'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
