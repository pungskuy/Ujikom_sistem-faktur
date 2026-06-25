<?php
$pageTitle = 'Tambah Perusahaan';
$activeMenu = 'perusahaan';
$activeSub = 'tambah_perusahaan';

require_once __DIR__ . '/../../classes/Perusahaan.php';
$model = new Perusahaan();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $model->create([
        'nama_perusahaan' => $_POST['nama_perusahaan'],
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

<h2 class="page-title"><i class="bi bi-building-add"></i> Tambah Data Perusahaan</h2>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telp" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
