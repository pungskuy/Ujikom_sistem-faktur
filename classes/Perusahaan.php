<?php
require_once __DIR__ . '/Database.php';

/**
 * Class Perusahaan
 * Model untuk mengelola data perusahaan (CRUD)
 */
class Perusahaan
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
     * Mengambil semua data perusahaan
     * @return array Daftar perusahaan
     */
    public function getAll()
    {
        $stmt = $this->db->query('SELECT * FROM perusahaan ORDER BY id_perusahaan ASC');
        return $stmt->fetchAll();
    }

    /**
     * Mengambil data perusahaan berdasarkan ID
     * @param int $id ID perusahaan
     * @return array|false Data perusahaan
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM perusahaan WHERE id_perusahaan = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Menambah data perusahaan baru
     * @param array $data Data perusahaan
     * @return bool True jika berhasil
     */
    public function create($data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO perusahaan (nama_perusahaan, alamat, no_telp) VALUES (?, ?, ?)'
        );
        return $stmt->execute([
            $data['nama_perusahaan'],
            $data['alamat'],
            $data['no_telp'],
        ]);
    }

    /**
     * Mengupdate data perusahaan
     * @param int $id ID perusahaan
     * @param array $data Data perusahaan baru
     * @return bool True jika berhasil
     */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE perusahaan SET nama_perusahaan=?, alamat=?, no_telp=? WHERE id_perusahaan=?'
        );
        return $stmt->execute([
            $data['nama_perusahaan'],
            $data['alamat'],
            $data['no_telp'],
            $id,
        ]);
    }

    /**
     * Menghapus data perusahaan
     * @param int $id ID perusahaan
     * @return bool True jika berhasil
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM perusahaan WHERE id_perusahaan = ?');
        return $stmt->execute([$id]);
    }
}
