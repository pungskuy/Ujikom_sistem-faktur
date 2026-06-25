<?php
$pageTitle = 'Edit Perusahaan';
$activeMenu = 'perusahaan';
$activeSub = 'list_perusahaan';

require_once __DIR__ . '/../../classes/Perusahaan.php';
$model = new Perusahaan();
$id = $_GET['id'] ?? 0;
$data = $model->getById($id);

if (!$data) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $model->update($id, [
        'nama_perusahaan' => $_POST['nama_perusahaan'],
        'alamat' => $_POST['alamat'],
        'no_telp' => $_POST['no_telp'],
    ]);
    if ($result) {
        header('Location: index.php?msg=Data berhasil diupdate');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<h2 class="page-title"><i class="bi bi-pencil"></i> Ubah Data Perusahaan</h2>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" class="form-control" value="<?= htmlspecialchars($data['nama_perusahaan']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($data['alamat']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($data['no_telp']) ?>">
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
