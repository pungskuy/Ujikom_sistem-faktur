<?php
require_once __DIR__ . '/../../classes/Faktur.php';

$no = $_GET['no'] ?? '';
if ($no) {
    $model = new Faktur();
    $model->delete($no);
}

header('Location: index.php?msg=Faktur berhasil dihapus');
exit;
