<?php
require_once __DIR__ . '/../../classes/Produk.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    $model = new Produk();
    $model->delete($id);
}

header('Location: index.php?msg=Data berhasil dihapus');
exit;
