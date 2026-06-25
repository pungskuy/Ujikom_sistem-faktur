<?php
/**
 * Class Database
 * Mengelola koneksi ke database MySQL menggunakan PDO
 * Mengimplementasikan pola Singleton agar hanya ada satu koneksi
 */
class Database
{
    private static $instance = null;
    private $connection;

    /**
     * Constructor private - mencegah instansiasi langsung
     * Membuat koneksi PDO ke database MySQL
     */
    private function __construct()
    {
        require_once __DIR__ . '/../config/database.php';

        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Koneksi database gagal: ' . $e->getMessage());
        }
    }

    /**
     * Mendapatkan instance tunggal dari class Database
     * @return Database Instance database
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Mendapatkan objek koneksi PDO
     * @return PDO Objek koneksi database
     */
    public function getConnection()
    {
        return $this->connection;
    }
}
