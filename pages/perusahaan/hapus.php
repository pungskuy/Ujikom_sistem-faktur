<?php
require_once __DIR__ . '/../../classes/Perusahaan.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    $model = new Perusahaan();
    $model->delete($id);
}

header('Location: index.php?msg=Data berhasil dihapus');
exit;
