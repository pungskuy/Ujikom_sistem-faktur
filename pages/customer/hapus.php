<?php
require_once __DIR__ . '/../../classes/Customer.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    $model = new Customer();
    $model->delete($id);
}

header('Location: index.php?msg=Data berhasil dihapus');
exit;
