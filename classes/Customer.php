<?php
require_once __DIR__ . '/Database.php';

/**
 * Class Customer
 * Model untuk mengelola data customer/pelanggan (CRUD)
 */
class Customer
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
     * Mengambil semua data customer
     * @return array Daftar customer
     */
    public function getAll()
    {
        $stmt = $this->db->query('SELECT * FROM customer ORDER BY id_customer ASC');
        return $stmt->fetchAll();
    }

    /**
     * Mengambil data customer berdasarkan ID
     * @param int $id ID customer
     * @return array|false Data customer
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM customer WHERE id_customer = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Menambah data customer baru
     * @param array $data Data customer
     * @return bool True jika berhasil
     */
    public function create($data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO customer (nama_customer, perusahaan_cust, alamat, no_telp) VALUES (?, ?, ?, ?)'
        );
        return $stmt->execute([
            $data['nama_customer'],
            $data['perusahaan_cust'],
            $data['alamat'],
            $data['no_telp'] ?? null,
        ]);
    }

    /**
     * Mengupdate data customer
     * @param int $id ID customer
     * @param array $data Data customer baru
     * @return bool True jika berhasil
     */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE customer SET nama_customer=?, perusahaan_cust=?, alamat=?, no_telp=? WHERE id_customer=?'
        );
        return $stmt->execute([
            $data['nama_customer'],
            $data['perusahaan_cust'],
            $data['alamat'],
            $data['no_telp'] ?? null,
            $id,
        ]);
    }

    /**
     * Menghapus data customer
     * @param int $id ID customer
     * @return bool True jika berhasil
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM customer WHERE id_customer = ?');
        return $stmt->execute([$id]);
    }
}
