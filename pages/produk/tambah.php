<?php
$pageTitle = 'Tambah Produk';
$activeMenu = 'produk';
$activeSub = 'tambah_produk';

require_once __DIR__ . '/../../classes/Produk.php';
$model = new Produk();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $model->create([
        'nama_produk' => $_POST['nama_produk'],
        'price' => $_POST['price'],
        'jenis' => $_POST['jenis'],
        'stock' => $_POST['stock'],
        'satuan' => $_POST['satuan'],
        'batch_ed' => $_POST['batch_ed'],
    ]);
    if ($result) {
        header('Location: index.php?msg=Data berhasil ditambahkan');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<h2 class="page-title"><i class="bi bi-box-seam"></i> Tambah Data Produk</h2>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="price" class="form-control" min="0" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Satuan</label>
                <input type="text" name="satuan" class="form-control" placeholder="Contoh: Ampul, Strip, Pcs" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Batch & ED</label>
                <input type="text" name="batch_ed" class="form-control" placeholder="Contoh: (ED 2021-05-10)">
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis</label>
                <input type="text" name="jenis" class="form-control" placeholder="Contoh: Obat">
            </div>
            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" min="0" value="0">
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
