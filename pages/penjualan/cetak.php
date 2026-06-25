<?php
$pageTitle = 'Cetak Faktur';
$activeMenu = 'penjualan';

require_once __DIR__ . '/../../classes/Faktur.php';
$model = new Faktur();
$noFaktur = $_GET['no'] ?? '';

$faktur = $model->getByNo($noFaktur);
if (!$faktur) {
    die('Faktur tidak ditemukan');
}

$details = $model->getDetail($noFaktur);

$subtotal = 0;
$totalQty = 0;
foreach ($details as $d) {
    $rowSub = $d['qty'] * $d['price'] * (1 - ($d['disc'] ?? 0) / 100);
    $subtotal += $rowSub;
    $totalQty += $d['qty'];
}

require_once __DIR__ . '/../../includes/header.php';
?>

<style>
/* Kustomisasi gaya cetak faktur agar presisi */
.faktur-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 30px;
    background: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
}

.faktur-header-layout {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 2px solid #333;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.faktur-header-left {
    flex: 1;
}

.faktur-header-left h2 {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 0 5px 0;
    color: #111;
}

.faktur-header-left p {
    margin: 0 0 3px 0;
    font-size: 0.85rem;
    color: #444;
}

.faktur-header-right {
    text-align: right;
    width: 320px;
}

.faktur-title {
    font-size: 1.8rem;
    font-weight: 700;
    letter-spacing: 6px;
    margin: 0 0 10px 0;
    color: #111;
}

.metadata-table {
    width: 100%;
    font-size: 0.85rem;
}

.metadata-table td {
    padding: 2px 0;
    border: none !important;
    text-align: left;
}

.metadata-table tr td:last-child {
    text-align: left;
    font-weight: 500;
}

.customer-info-section {
    margin-bottom: 20px;
}

.customer-info-table {
    font-size: 0.85rem;
    width: 50%;
}

.customer-info-table td {
    padding: 3px 0;
    border: none !important;
}

.customer-info-table tr td:first-child {
    font-weight: 600;
}

.items-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
    font-size: 0.85rem;
}

.items-table th {
    border-top: 1px solid #333;
    border-bottom: 1px solid #333;
    padding: 8px 5px;
    font-weight: 700;
    text-transform: uppercase;
}

.items-table td {
    border-bottom: 1px solid #eee;
    padding: 8px 5px;
}

.items-table .total-qty-row td {
    border-top: 1px solid #333;
    border-bottom: 1px solid #333;
    padding: 6px 5px;
}

.faktur-footer-section {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-top: 20px;
    font-size: 0.85rem;
}

.faktur-footer-left {
    width: 50%;
}

.faktur-footer-left .catatan {
    border: 1px solid #ddd;
    padding: 10px;
    border-radius: 4px;
    margin-bottom: 25px;
    font-size: 0.8rem;
    line-height: 1.4;
    background-color: #fafafa;
}

.faktur-footer-right {
    width: 40%;
}

.summary-table {
    width: 100%;
    margin-bottom: 25px;
}

.summary-table td {
    padding: 4px 0;
    border: none !important;
}

.summary-table tr td:last-child {
    text-align: right;
}

.signatures-layout {
    display: flex;
    justify-content: space-between;
    width: 100%;
    margin-top: 10px;
}

.signature-box {
    text-align: center;
    width: 200px;
}

.signature-space {
    height: 70px;
}

@media print {
    body {
        background: #fff;
    }
    .faktur-container {
        padding: 0;
        max-width: 100%;
    }
    .faktur-footer-left .catatan {
        background-color: transparent;
    }
}
</style>

<div class="faktur-container">
    <!-- Header Faktur -->
    <div class="faktur-header-layout">
        <div class="faktur-header-left">
            <!-- Logo Cross Pharmacy Vector -->
            <svg width="45" height="45" viewBox="0 0 100 100" style="float: left; margin-right: 15px; margin-top: 5px;">
                <circle cx="50" cy="50" r="44" fill="none" stroke="#333" stroke-width="6"/>
                <path d="M 50,22 L 50,78 M 22,50 L 78,50" stroke="#333" stroke-width="14" stroke-linecap="square"/>
            </svg>
            <div>
                <h2><?= htmlspecialchars($faktur['nama_perusahaan']) ?></h2>
                <?php if (stripos($faktur['nama_perusahaan'], 'APOTEK Demo') !== false): ?>
                    <p>No. Surat Izin Apotek : 503/00686/DPM-PTSP/kes/XII/2018</p>
                    <p><?= htmlspecialchars($faktur['alamat_perusahaan']) ?></p>
                    <p>Telp. <?= htmlspecialchars($faktur['no_telp']) ?>, Email: support@vmedis.com, Website: vmedis.com</p>
                <?php else: ?>
                    <p><?= htmlspecialchars($faktur['alamat_perusahaan']) ?></p>
                    <p>Telp. <?= htmlspecialchars($faktur['no_telp']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="faktur-header-right">
            <h1 class="faktur-title">FAKTUR</h1>
            <table class="metadata-table">
                <tr>
                    <td width="100">Kasir</td>
                    <td width="10">:</td>
                    <td><?= htmlspecialchars($faktur['user']) ?></td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>:</td>
                    <td><?= date('d F Y H:i:s', strtotime($faktur['tgl_faktur'])) ?></td>
                </tr>
                <tr>
                    <td>No. Faktur</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($faktur['no_faktur']) ?></td>
                </tr>
                <tr>
                    <td>Pembayaran</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($faktur['metode_bayar']) ?></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Informasi Pelanggan -->
    <div class="customer-info-section">
        <table class="customer-info-table">
            <tr>
                <td width="140">Nama Pelanggan</td>
                <td width="15">:</td>
                <td><?= htmlspecialchars($faktur['nama_customer']) ?></td>
            </tr>
            <tr>
                <td>No. Telp</td>
                <td>:</td>
                <td><?= htmlspecialchars($faktur['no_telp_customer'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><?= htmlspecialchars($faktur['alamat_customer']) ?></td>
            </tr>
        </table>
    </div>

    <!-- Tabel Detail Barang -->
    <table class="items-table">
        <thead>
            <tr>
                <th width="40" class="text-center">NO</th>
                <th>Nama Barang</th>
                <th width="60" class="text-center">Qty</th>
                <th width="80" class="text-center">Satuan</th>
                <th width="180">Batch & ED</th>
                <th width="110" class="text-end">Harga</th>
                <th width="60" class="text-center">Disc</th>
                <th width="120" class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($details as $d): ?>
            <?php 
                $itemDisc = $d['disc'] ?? 0;
                $rowSub = $d['qty'] * $d['price'] * (1 - $itemDisc / 100); 
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($d['nama_produk']) ?></td>
                <td class="text-center"><?= $d['qty'] ?></td>
                <td class="text-center"><?= htmlspecialchars($d['satuan'] ?? '-') ?></td>
                <td><?= htmlspecialchars($d['batch_ed'] ?? '-') ?></td>
                <td class="text-end"><?= number_format($d['price'], 0, ',', '.') ?></td>
                <td class="text-center"><?= $itemDisc ?>%</td>
                <td class="text-end"><?= number_format($rowSub, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <!-- Baris Total Qty -->
            <tr class="total-qty-row">
                <td></td>
                <td></td>
                <td class="text-center fw-bold"><?= $totalQty ?></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <!-- Bagian Bawah Faktur -->
    <div class="faktur-footer-section">
        <div class="faktur-footer-left">
            <div class="catatan">
                <strong>Catatan:</strong><br>
                Terimakasih Telah berkunjung, semoga sehat selalu.<br>
                Maaf, barang yang sudah dibeli tidak dapat ditukar atau dikembalikan.
            </div>
            
            <div class="signatures-layout">
                <div class="signature-box">
                    <p>Penerima / Pembeli</p>
                    <div class="signature-space"></div>
                    <p class="mb-0">...................................</p>
                </div>
            </div>
        </div>

        <div class="faktur-footer-right">
            <!-- Rincian Biaya -->
            <table class="summary-table">
                <tr>
                    <td class="fw-bold">Total</td>
                    <td>:</td>
                    <td class="fw-bold"><?= number_format($subtotal, 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td>Diskon</td>
                    <td>:</td>
                    <td>0</td>
                </tr>
                <tr>
                    <td>Pajak</td>
                    <td>:</td>
                    <td><?= number_format($faktur['ppn'], 0, ',', '.') ?></td>
                </tr>
                <tr class="fw-bold" style="border-top: 1.5px solid #333; border-bottom: 1.5px solid #333;">
                    <td style="padding: 6px 0;">Grand Total</td>
                    <td style="padding: 6px 0;">:</td>
                    <td style="padding: 6px 0;"><?= number_format($faktur['grand_total'], 0, ',', '.') ?></td>
                </tr>
            </table>

            <div class="signatures-layout justify-content-end">
                <div class="signature-box">
                    <p><?= htmlspecialchars($faktur['nama_perusahaan']) ?></p>
                    <div class="signature-space"></div>
                    <p class="mb-0">...................................</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Aksi (Hanya Tampil di Layar) -->
    <div class="mt-5 no-print text-center">
        <button onclick="window.print()" class="btn btn-primary btn-lg"><i class="bi bi-printer"></i> Cetak Faktur</button>
        <a href="index.php" class="btn btn-secondary btn-lg">Kembali</a>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
