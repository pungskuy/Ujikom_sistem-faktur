<?php
$pageTitle = 'Tambah Customer';
$activeMenu = 'customer';
$activeSub = 'tambah_customer';

require_once __DIR__ . '/../../classes/Customer.php';
$model = new Customer();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $model->create([
        'nama_customer' => $_POST['nama_customer'],
        'perusahaan_cust' => $_POST['perusahaan_cust'],
        'alamat' => $_POST['alamat'],
        'no_telp' => $_POST['no_telp'],
    ]);
    if ($result) {
        header('Location: index.php?msg=Data berhasil ditambahkan');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<h2 class="page-title"><i class="bi bi-person-plus"></i> Tambah Data Customer</h2>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Customer</label>
                <input type="text" name="nama_customer" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Perusahaan Customer</label>
                <input type="text" name="perusahaan_cust" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telp" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
