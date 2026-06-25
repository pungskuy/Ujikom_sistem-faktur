<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Produk.php';

/**
 * Class Faktur
 * Model untuk mengelola transaksi faktur penjualan (CRUD)
 */
class Faktur
{
    private $db;

    /**
     * Constructor - inisialisasi koneksi database
     */
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Mengambil semua data faktur beserta relasi customer dan perusahaan
     * @return array Daftar faktur
     */
    public function getAll()
    {
        $sql = 'SELECT f.*, c.nama_customer, p.nama_perusahaan
                FROM faktur f
                LEFT JOIN customer c ON f.id_customer = c.id_customer
                LEFT JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
                ORDER BY f.tgl_faktur DESC';
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Mengambil data faktur berdasarkan nomor faktur
     * @param string $noFaktur Nomor faktur
     * @return array|false Data faktur
     */
    public function getByNo($noFaktur)
    {
        $sql = 'SELECT f.*, c.nama_customer, c.perusahaan_cust, c.alamat AS alamat_customer, c.no_telp AS no_telp_customer,
                       p.nama_perusahaan, p.alamat AS alamat_perusahaan, p.no_telp
                FROM faktur f
                LEFT JOIN customer c ON f.id_customer = c.id_customer
                LEFT JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
                WHERE f.no_faktur = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$noFaktur]);
        return $stmt->fetch();
    }

    /**
     * Mengambil detail item faktur
     * @param string $noFaktur Nomor faktur
     * @return array Daftar detail faktur
     */
    public function getDetail($noFaktur)
    {
        $sql = 'SELECT d.*, pr.nama_produk, pr.jenis, pr.satuan, pr.batch_ed
                FROM detail_faktur d
                JOIN produk pr ON d.id_produk = pr.id_produk
                WHERE d.no_faktur = ?
                ORDER BY d.id_detail ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$noFaktur]);
        return $stmt->fetchAll();
    }

    /**
     * Generate nomor faktur otomatis
     * Format: PJ + YYMMDD + 4 digit urut
     * @return string Nomor faktur baru
     */
    public function generateNoFaktur()
    {
        $prefix = 'PJ' . date('ymd');
        $stmt = $this->db->prepare("SELECT no_faktur FROM faktur WHERE no_faktur LIKE ? ORDER BY no_faktur DESC LIMIT 1");
        $stmt->execute([$prefix . '%']);
        $last = $stmt->fetch();

        if ($last) {
            $num = (int) substr($last['no_faktur'], -4) + 1;
        } else {
            $num = 1;
        }

        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Menyimpan faktur baru beserta detail item
     * Algoritma: hitung subtotal dari qty*price, tambah PPN 10%, kurangi DP
     * @param array $header Data header faktur
     * @param array $items Array item detail (id_produk, qty, price)
     * @return bool True jika berhasil
     */
    public function create($header, $items)
    {
        try {
            $this->db->beginTransaction();

            $subtotal = 0;
            foreach ($items as $item) {
                $itemDisc = isset($item['disc']) ? (int) $item['disc'] : 0;
                $subtotal += $item['qty'] * $item['price'] * (1 - $itemDisc / 100);
            }

            $ppn = $subtotal * 0.10;
            $grandTotal = $subtotal + $ppn - ($header['dp'] ?? 0);

            $stmt = $this->db->prepare(
                'INSERT INTO faktur (no_faktur, tgl_faktur, due_date, metode_bayar, ppn, dp, grand_total, user, id_customer, id_perusahaan)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $header['no_faktur'],
                $header['tgl_faktur'],
                $header['due_date'],
                $header['metode_bayar'],
                $ppn,
                $header['dp'] ?? 0,
                $grandTotal,
                $header['user'],
                $header['id_customer'],
                $header['id_perusahaan'],
            ]);

            $produkModel = new Produk();
            $stmtDetail = $this->db->prepare(
                'INSERT INTO detail_faktur (id_produk, no_faktur, qty, price, disc) VALUES (?, ?, ?, ?, ?)'
            );

            foreach ($items as $item) {
                $itemDisc = isset($item['disc']) ? (int) $item['disc'] : 0;
                $stmtDetail->execute([
                    $item['id_produk'],
                    $header['no_faktur'],
                    $item['qty'],
                    $item['price'],
                    $itemDisc,
                ]);
                $produkModel->kurangiStok($item['id_produk'], $item['qty']);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Menghapus faktur beserta detail
     * @param string $noFaktur Nomor faktur
     * @return bool True jika berhasil
     */
    public function delete($noFaktur)
    {
        $stmt = $this->db->prepare('DELETE FROM faktur WHERE no_faktur = ?');
        return $stmt->execute([$noFaktur]);
    }
}
