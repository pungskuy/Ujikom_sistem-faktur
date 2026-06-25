<?php
$pageTitle = 'Tambah Penjualan';
$activeMenu = 'penjualan';
$activeSub = 'tambah_penjualan';

require_once __DIR__ . '/../../classes/Faktur.php';
require_once __DIR__ . '/../../classes/Customer.php';
require_once __DIR__ . '/../../classes/Perusahaan.php';
require_once __DIR__ . '/../../classes/Produk.php';

$fakturModel = new Faktur();
$customerModel = new Customer();
$perusahaanModel = new Perusahaan();
$produkModel = new Produk();

$customers = $customerModel->getAll();
$perusahaans = $perusahaanModel->getAll();
$produks = $produkModel->getAll();
$noFaktur = $fakturModel->generateNoFaktur();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $items = [];
    if (isset($_POST['id_produk'])) {
        foreach ($_POST['id_produk'] as $i => $idProduk) {
            if ($idProduk && $_POST['qty'][$i] > 0) {
                $items[] = [
                    'id_produk' => $idProduk,
                    'qty' => (int) $_POST['qty'][$i],
                    'price' => (float) $_POST['price'][$i],
                    'disc' => (int) ($_POST['disc'][$i] ?? 0),
                ];
            }
        }
    }

    if (!empty($items)) {
        $header = [
            'no_faktur' => $_POST['no_faktur'],
            'tgl_faktur' => $_POST['tgl_faktur'],
            'due_date' => $_POST['due_date'],
            'metode_bayar' => $_POST['metode_bayar'],
            'dp' => (float) ($_POST['dp'] ?? 0),
            'user' => $_POST['user'],
            'id_customer' => $_POST['id_customer'],
            'id_perusahaan' => $_POST['id_perusahaan'],
        ];

        if ($fakturModel->create($header, $items)) {
            header('Location: index.php?msg=Faktur berhasil dibuat');
            exit;
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<h2 class="page-title"><i class="bi bi-cart-plus"></i> Tambah Data Penjualan</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" id="formPenjualan">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">No. Faktur</label>
                    <input type="text" name="no_faktur" class="form-control" value="<?= $noFaktur ?>" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Faktur</label>
                    <input type="date" name="tgl_faktur" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Customer</label>
                    <select name="id_customer" class="form-select" required>
                        <option value="">-- Pilih Customer --</option>
                        <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id_customer'] ?>"><?= htmlspecialchars($c['nama_customer']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Perusahaan</label>
                    <select name="id_perusahaan" class="form-select" required>
                        <option value="">-- Pilih Perusahaan --</option>
                        <?php foreach ($perusahaans as $p): ?>
                        <option value="<?= $p['id_perusahaan'] ?>"><?= htmlspecialchars($p['nama_perusahaan']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Metode Bayar</label>
                    <select name="metode_bayar" class="form-select" required>
                        <option value="TUNAI">TUNAI</option>
                        <option value="TRANSFER">TRANSFER</option>
                        <option value="KREDIT">KREDIT</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kasir/User</label>
                    <input type="text" name="user" class="form-control" value="Kasir1" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Down Payment (DP)</label>
                    <input type="number" name="dp" id="dp" class="form-control" min="0" value="0">
                </div>
            </div>

            <hr>
            <h5>Detail Produk</h5>
            <table class="table" id="tblDetail">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th width="80">Qty</th>
                        <th width="100">Satuan</th>
                        <th width="180">Batch & ED</th>
                        <th width="120">Harga</th>
                        <th width="100">Disc (%)</th>
                        <th width="120">Subtotal</th>
                        <th width="50"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="item-row">
                        <td>
                            <select name="id_produk[]" class="form-select produk-select" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php foreach ($produks as $pr): ?>
                                <option value="<?= $pr['id_produk'] ?>" data-price="<?= $pr['price'] ?>" data-satuan="<?= htmlspecialchars($pr['satuan'] ?? '-') ?>" data-batch="<?= htmlspecialchars($pr['batch_ed'] ?? '-') ?>">
                                    <?= htmlspecialchars($pr['nama_produk']) ?> (Stok: <?= $pr['stock'] ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><input type="number" name="qty[]" class="form-control qty-input" min="1" value="1"></td>
                        <td><input type="text" class="form-control satuan-display" readonly></td>
                        <td><input type="text" class="form-control batch-display" readonly></td>
                        <td><input type="number" name="price[]" class="form-control price-input" min="0" readonly></td>
                        <td><input type="number" name="disc[]" class="form-control disc-input" min="0" max="100" value="0"></td>
                        <td><input type="text" class="form-control subtotal-display" readonly></td>
                        <td><button type="button" class="btn btn-danger btn-sm btn-remove" disabled><i class="bi bi-x"></i></button></td>
                    </tr>
                </tbody>
            </table>
            <button type="button" class="btn btn-secondary btn-sm mb-3" id="btnTambahBaris"><i class="bi bi-plus"></i> Tambah Baris</button>

            <div class="row justify-content-end">
                <div class="col-md-4">
                    <table class="table table-sm">
                        <tr><td>Subtotal</td><td class="text-end" id="totalSubtotal">Rp 0</td></tr>
                        <tr><td>PPN (10%)</td><td class="text-end" id="totalPpn">Rp 0</td></tr>
                        <tr><td>DP</td><td class="text-end" id="totalDp">Rp 0</td></tr>
                        <tr class="fw-bold"><td>Grand Total</td><td class="text-end" id="grandTotal">Rp 0</td></tr>
                    </table>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Faktur</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    function formatRupiah(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function hitungTotal() {
        var subtotal = 0;
        $('#tblDetail tbody tr').each(function() {
            var qty = parseInt($(this).find('.qty-input').val()) || 0;
            var price = parseFloat($(this).find('.price-input').val()) || 0;
            var disc = parseInt($(this).find('.disc-input').val()) || 0;
            var rowSub = qty * price * (1 - disc / 100);
            $(this).find('.subtotal-display').val(formatRupiah(rowSub));
            subtotal += rowSub;
        });
        var ppn = subtotal * 0.10;
        var dp = parseFloat($('#dp').val()) || 0;
        var grand = subtotal + ppn - dp;

        $('#totalSubtotal').text(formatRupiah(subtotal));
        $('#totalPpn').text(formatRupiah(ppn));
        $('#totalDp').text(formatRupiah(dp));
        $('#grandTotal').text(formatRupiah(grand));
    }

    $(document).on('change', '.produk-select', function() {
        var selectedOpt = $(this).find(':selected');
        var price = selectedOpt.data('price') || 0;
        var satuan = selectedOpt.data('satuan') || '-';
        var batch = selectedOpt.data('batch') || '-';
        
        var row = $(this).closest('tr');
        row.find('.price-input').val(price);
        row.find('.satuan-display').val(satuan);
        row.find('.batch-display').val(batch);
        hitungTotal();
    });

    $(document).on('input', '.qty-input, .disc-input, #dp', function() {
        hitungTotal();
    });

    $('#btnTambahBaris').click(function() {
        var newRow = $('#tblDetail tbody tr:first').clone();
        newRow.find('select').val('');
        newRow.find('.qty-input').val(1);
        newRow.find('.satuan-display').val('');
        newRow.find('.batch-display').val('');
        newRow.find('.price-input').val('');
        newRow.find('.disc-input').val(0);
        newRow.find('.subtotal-display').val('');
        newRow.find('.btn-remove').prop('disabled', false);
        $('#tblDetail tbody').append(newRow);
    });

    $(document).on('click', '.btn-remove', function() {
        $(this).closest('tr').remove();
        hitungTotal();
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
