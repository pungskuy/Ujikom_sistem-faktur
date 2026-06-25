<?php
require_once __DIR__ . '/Database.php';

/**
 * Class Produk
 * Model untuk mengelola data produk/barang (CRUD)
 */
class Produk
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
     * Mengambil semua data produk
     * @return array Daftar produk
     */
    public function getAll()
    {
        $stmt = $this->db->query('SELECT * FROM produk ORDER BY id_produk ASC');
        return $stmt->fetchAll();
    }

    /**
     * Mengambil data produk berdasarkan ID
     * @param int $id ID produk
     * @return array|false Data produk
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM produk WHERE id_produk = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Menambah data produk baru
     * @param array $data Data produk
     * @return bool True jika berhasil
     */
    public function create($data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO produk (nama_produk, price, jenis, stock, satuan, batch_ed) VALUES (?, ?, ?, ?, ?, ?)'
        );
        return $stmt->execute([
            $data['nama_produk'],
            $data['price'],
            $data['jenis'],
            $data['stock'],
            $data['satuan'] ?? null,
            $data['batch_ed'] ?? null,
        ]);
    }

    /**
     * Mengupdate data produk
     * @param int $id ID produk
     * @param array $data Data produk baru
     * @return bool True jika berhasil
     */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE produk SET nama_produk=?, price=?, jenis=?, stock=?, satuan=?, batch_ed=? WHERE id_produk=?'
        );
        return $stmt->execute([
            $data['nama_produk'],
            $data['price'],
            $data['jenis'],
            $data['stock'],
            $data['satuan'] ?? null,
            $data['batch_ed'] ?? null,
            $id,
        ]);
    }

    /**
     * Menghapus data produk
     * @param int $id ID produk
     * @return bool True jika berhasil
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM produk WHERE id_produk = ?');
        return $stmt->execute([$id]);
    }

    /**
     * Mengurangi stok produk setelah penjualan
     * @param int $id ID produk
     * @param int $qty Jumlah yang dikurangi
     * @return bool True jika berhasil
     */
    public function kurangiStok($id, $qty)
    {
        $stmt = $this->db->prepare('UPDATE produk SET stock = stock - ? WHERE id_produk = ? AND stock >= ?');
        return $stmt->execute([$qty, $id, $qty]);
    }
}
